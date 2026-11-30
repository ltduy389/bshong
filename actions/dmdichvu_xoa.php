<?php
/**
 * File được tạo bởi Đoàn Thanh Vũ - DEV
 * Email: dtvu.leopardsolutions@gmail.com
 * Công ty Cổ phần LeoPard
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

/* POST */
if (isset($_POST["_id"])) $id = $_POST["_id"]; else $id = null;

/* LOAD */
$data = pkDmdichvu::find($id);
$success = $data->delete();

if ($success) {
	echo '';
} else {
	echo 'ERROR';
}