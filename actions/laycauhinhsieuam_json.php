<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/23/2019 9:56:31 PM
	 */ 

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");

	$sql = ' SELECT * FROM pk_cauinhsieuam WHERE 1';
	$service = new dataservice();
	$data = $service->ExecuteQuery($sql);
	$phangiai = $data[0]['phangiai'];
	$array_phangiai = explode('x',$phangiai);

	/* JSON */
	$array = array();
	$array['width'] = $array_phangiai[0];
	$array['height'] = $array_phangiai[1];


	/* Chuyển mảng dữ liệu thành Json và trả nó về */
	echo json_encode($array);
?>
