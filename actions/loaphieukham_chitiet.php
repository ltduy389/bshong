<?php
/**
 * File du?c t?o b?i Ðoàn Thanh Vu - DEV
 * Email: dtvu.leopardsolutions@gmail.com
 * Công ty C? ph?n LeoPard
 * Website: leopardjsc.com
 * Date created: 22/06/2024 10:21:00 PM
 */

if (!isset($_SESSION)) {
	session_start();
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
spl_autoload_register(function ($TenLop) {
	$autoload = true;
	$index = 1;
	$rootPath = dirname(__DIR__);
	while ($autoload) {
		$filePath = $rootPath . "/classes/$TenLop.php";
		if (file_exists($filePath)) {
			require_once $filePath;
			$autoload = false;
		} else {
			$index++;
		}
		$rootPath .= '/..';
		if ($index == 10) $autoload = false;
	}
});
require_once '../classes/qvDataLaravels.php';
function doingay($str){
	$ar = explode(" ",$str);
	$ar1 = explode("-",$ar[0]);
	return $ar1[2]."/".$ar1[1]."/".$ar1[0];
}
/**
 * Post field
 */

if (isset($_POST['_mahs'])) {
	$sql= " SELECT hs.*,bn.*,pk.* FROM `pk_hoso` hs 
INNER JOIN pk_benhnhan bn ON bn.id = hs.mabn 
INNER JOIN pk_phieukhamphusan pk ON pk.mahs = hs.mahs WHERE hs.mahs='".$_POST['_mahs']."' ";
	$service = new dataservice();
	$dataBN = $service->ExecuteQuery($sql);	
	unset($dataBN[0]['id']);

	$dataBN[0]['ngaykham'] = doingay($dataBN[0]['ngaykham']);
	$dataBN[0]['ngaytaikham'] = doingay($dataBN[0]['ngaytaikham']);
	echo json_encode($dataBN[0]);
} else {
	echo '[]';
}