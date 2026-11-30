<?php    
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    $d = strtotime("+0 Minutes");
    $time_dx = date("Y-m-d H:i:s", $d);
    if(!isset($_SESSION))
    {
        ob_start();
        session_start();
    }
    spl_autoload_register(function ($TenLop) {
        $file = 'classes/' . $TenLop. '.php';
        if (is_readable($file))
        {
            require_once($file);
        }
        else
            trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
    });
	$_SESSION["manguoidung_pkdk"] = "";	
	$_SESSION["tennguoidung_pkdk"] = "";	

?>