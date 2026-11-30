[CmdletBinding()]
param(
    [string]$SiteName = 'bshong',
    [ValidateRange(1024, 65535)]
    [int]$Port = 8085
)

$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$runtimeRoot = Join-Path $projectRoot '.runtime'
$phpRoot = Join-Path $runtimeRoot 'php54'
$phpCgi = Join-Path $phpRoot 'php-cgi.exe'
$resultFile = Join-Path $runtimeRoot 'iis-setup-result.json'
$siteUrl = "http://localhost:$Port/"

New-Item -ItemType Directory -Path $runtimeRoot -Force | Out-Null
Start-Transcript -Path (Join-Path $runtimeRoot 'iis-setup.log') -Force | Out-Null

try {
    @{ status = 'starting'; url = $siteUrl } | ConvertTo-Json | Set-Content -LiteralPath $resultFile -Encoding UTF8

    $identity = [Security.Principal.WindowsIdentity]::GetCurrent()
    $principal = New-Object Security.Principal.WindowsPrincipal($identity)
    if (-not $principal.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) {
        throw 'Run this script in PowerShell as Administrator.'
    }
    if (-not (Test-Path -LiteralPath $phpCgi)) {
        throw "PHP 5.4 FastCGI is missing: $phpCgi"
    }
    if (-not (Test-Path -LiteralPath (Join-Path $phpRoot 'ext\ZendLoader.dll'))) {
        throw 'Zend Guard Loader for PHP 5.4 is missing.'
    }

    Add-Type -Path (Join-Path $env:windir 'System32\inetsrv\Microsoft.Web.Administration.dll')
    $manager = New-Object Microsoft.Web.Administration.ServerManager
    $configuration = $manager.GetApplicationHostConfiguration()
    $modules = $configuration.GetSection('system.webServer/globalModules').GetCollection()
    if (-not @($modules | Where-Object { $_['name'] -eq 'FastCgiModule' }).Count) {
        $manager.Dispose()
        Enable-WindowsOptionalFeature -Online -FeatureName IIS-CGI -All -NoRestart | Out-Null
        $manager = New-Object Microsoft.Web.Administration.ServerManager
        $configuration = $manager.GetApplicationHostConfiguration()
    }

    $site = $manager.Sites[$SiteName]
    if ($site -and $site.Applications['/'].VirtualDirectories['/'].PhysicalPath -ne $projectRoot) {
        throw "Site '$SiteName' already points to another project. No changes were made."
    }
    $bindingInfos = @("127.0.0.1:${Port}:", "[::1]:${Port}:")
    foreach ($otherSite in $manager.Sites) {
        if ($otherSite.Name -eq $SiteName) { continue }
        foreach ($binding in $otherSite.Bindings) {
            if ($binding.Protocol -eq 'http' -and $binding.BindingInformation -in ($bindingInfos + "*:${Port}:")) {
                throw "Port $Port is already used by IIS site '$($otherSite.Name)'."
            }
        }
    }
    $pool = $manager.ApplicationPools[$SiteName]
    if ($pool) {
        foreach ($otherSite in $manager.Sites) {
            if ($otherSite.Name -eq $SiteName) { continue }
            if (@($otherSite.Applications | Where-Object { $_.ApplicationPoolName -eq $SiteName }).Count) {
                throw "Application pool '$SiteName' is used by another site."
            }
        }
    }

    $appCmd = Join-Path $env:windir 'System32\inetsrv\appcmd.exe'
    $backupName = 'bshong-before-' + (Get-Date -Format 'yyyyMMdd-HHmmss')
    & $appCmd add backup $backupName
    if ($LASTEXITCODE -ne 0) { throw 'Could not back up the IIS configuration.' }

    if (-not $pool) { $pool = $manager.ApplicationPools.Add($SiteName) }
    $pool.ManagedRuntimeVersion = ''
    $pool.ManagedPipelineMode = [Microsoft.Web.Administration.ManagedPipelineMode]::Integrated
    $pool.Enable32BitAppOnWin64 = $true
    $pool.AutoStart = $true
    $pool.ProcessModel.IdentityType = [Microsoft.Web.Administration.ProcessModelIdentityType]::ApplicationPoolIdentity

    $fastCgi = $configuration.GetSection('system.webServer/fastCgi').GetCollection()
    $phpApplication = $fastCgi | Where-Object { $_['fullPath'] -eq $phpCgi -and $_['arguments'] -eq '' } | Select-Object -First 1
    if (-not $phpApplication) {
        $phpApplication = $fastCgi.CreateElement('application')
        $phpApplication['fullPath'] = [string]$phpCgi
        $phpApplication['arguments'] = ''
        $fastCgi.Add($phpApplication) | Out-Null
    }
    $phpApplication['instanceMaxRequests'] = [uint32]10000
    $phpApplication['activityTimeout'] = [uint32]120
    $phpApplication['requestTimeout'] = [uint32]120
    $phpApplication['monitorChangesTo'] = [string](Join-Path $phpRoot 'php.ini')
    $phpEnvironment = $phpApplication.GetCollection('environmentVariables')
    foreach ($setting in @(@{ Name = 'PHPRC'; Value = $phpRoot }, @{ Name = 'PHP_FCGI_MAX_REQUESTS'; Value = '10000' })) {
        $variable = $phpEnvironment | Where-Object { $_['name'] -eq $setting.Name } | Select-Object -First 1
        if (-not $variable) {
            $variable = $phpEnvironment.CreateElement('environmentVariable')
            $variable['name'] = $setting.Name
            $phpEnvironment.Add($variable) | Out-Null
        }
        $variable['value'] = [string]$setting.Value
    }

    if (-not $site) {
        $site = $manager.Sites.Add($SiteName, 'http', $bindingInfos[0], $projectRoot)
    }
    foreach ($bindingInfo in $bindingInfos) {
        if (-not @($site.Bindings | Where-Object { $_.Protocol -eq 'http' -and $_.BindingInformation -eq $bindingInfo }).Count) {
            $site.Bindings.Add($bindingInfo, 'http') | Out-Null
        }
    }
    $site.ServerAutoStart = $true
    $site.Applications['/'].ApplicationPoolName = $SiteName
    $site.LogFile.Directory = Join-Path $runtimeRoot 'iis-logs'

    $configuration.GetSection('system.webServer/handlers', $SiteName).OverrideMode = [Microsoft.Web.Administration.OverrideMode]::Allow
    $anonymous = $configuration.GetSection('system.webServer/security/authentication/anonymousAuthentication', $SiteName)
    $anonymous['enabled'] = $true
    $anonymous['userName'] = ''

    $webConfigPath = Join-Path $projectRoot 'web.config'
    [xml]$webConfig = Get-Content -LiteralPath $webConfigPath -Raw
    $phpHandler = $webConfig.SelectSingleNode('/configuration/system.webServer/handlers/add[@name="PHP"]')
    $phpHandler.SetAttribute('scriptProcessor', $phpCgi)
    $xmlSettings = New-Object System.Xml.XmlWriterSettings
    $xmlSettings.Encoding = New-Object System.Text.UTF8Encoding($false)
    $xmlSettings.Indent = $true
    $xmlSettings.IndentChars = '    '
    $xmlSettings.NewLineChars = "`n"
    $xmlWriter = [System.Xml.XmlWriter]::Create($webConfigPath, $xmlSettings)
    try { $webConfig.Save($xmlWriter) } finally { $xmlWriter.Dispose() }
    [System.IO.File]::AppendAllText($webConfigPath, "`n", $xmlSettings.Encoding)
    $manager.CommitChanges()

    Start-Service WAS
    Start-Service W3SVC
    $manager.Dispose()
    $manager = New-Object Microsoft.Web.Administration.ServerManager
    $pool = $manager.ApplicationPools[$SiteName]
    if ($pool.State -eq [Microsoft.Web.Administration.ObjectState]::Stopped) {
        $pool.Start() | Out-Null
    } elseif ($pool.State -eq [Microsoft.Web.Administration.ObjectState]::Started) {
        $pool.Recycle() | Out-Null
    }

    $poolAccount = "IIS AppPool\$SiteName"
    $poolSid = $null
    for ($attempt = 0; $attempt -lt 10 -and -not $poolSid; $attempt++) {
        try {
            $poolIdentity = New-Object Security.Principal.NTAccount('IIS AppPool', $SiteName)
            $poolSid = $poolIdentity.Translate([Security.Principal.SecurityIdentifier]).Value
        } catch [Security.Principal.IdentityNotMappedException] {
            Start-Sleep -Milliseconds 500
        }
    }
    if (-not $poolSid) { throw "IIS application pool identity is not available: $poolAccount" }
    $poolTrustee = "*$poolSid"
    & icacls.exe $projectRoot /grant "${poolTrustee}:(OI)(CI)(RX)"
    if ($LASTEXITCODE -ne 0) { throw 'Could not grant IIS access to the project.' }
    $writablePaths = @('.runtime\sessions', '.runtime\iis-logs', 'log\error', 'QRimg', 'frames\uploads')
    foreach ($relativePath in $writablePaths) {
        $writablePath = Join-Path $projectRoot $relativePath
        New-Item -ItemType Directory -Path $writablePath -Force | Out-Null
        & icacls.exe $writablePath /grant "${poolTrustee}:(OI)(CI)(M)"
        if ($LASTEXITCODE -ne 0) { throw "Could not grant IIS write access to $relativePath" }
    }
    $phpLog = Join-Path $runtimeRoot 'php-error.log'
    if (-not (Test-Path -LiteralPath $phpLog)) { New-Item -ItemType File -Path $phpLog | Out-Null }
    & icacls.exe $phpLog /grant "${poolTrustee}:(M)"
    if ($LASTEXITCODE -ne 0) { throw 'Could not grant IIS write access to the PHP log.' }

    $site = $manager.Sites[$SiteName]
    if ($site.State -eq [Microsoft.Web.Administration.ObjectState]::Stopped) { $site.Start() | Out-Null }
    @{ status = 'ready'; site = $SiteName; url = $siteUrl; physicalPath = $projectRoot; backup = $backupName } |
        ConvertTo-Json | Set-Content -LiteralPath $resultFile -Encoding UTF8
    Write-Output "IIS site is ready: $siteUrl"
} catch {
    @{ status = 'failed'; error = $_.Exception.Message; location = $_.InvocationInfo.PositionMessage; url = $siteUrl } |
        ConvertTo-Json | Set-Content -LiteralPath $resultFile -Encoding UTF8
    Write-Error $_
    exit 1
} finally {
    if ($manager) { $manager.Dispose() }
    Stop-Transcript | Out-Null
}
