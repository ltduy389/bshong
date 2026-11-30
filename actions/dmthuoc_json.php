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

	/* POST */
	if(isset($_POST["_mathuoc"])) $mathuoc = $_POST["_mathuoc"]; else $mathuoc = "";

	/* LOAD */
	$dmthuoc = new oppinc();
	$dmthuoc->Set_tableName("pk_dmthuoc");
	$dmthuoc->Set_tableNameKey("mathuoc");
	$dmthuoc->Set_Field("mathuoc", $mathuoc);
	$data = $dmthuoc->LoadList();

	/* JSON */
	$array = array();
	$array['mathuoc'] = $data[0]['mathuoc'];
	$array['tenthuoc'] = $data[0]['tenthuoc'];
	$array['tengoc'] = $data[0]['tengoc'];
	$array['hamluong'] = $data[0]['hamluong'];
    $array['donvi'] = $data[0]['donvi'];
    $array['dongia'] = $data[0]['dongia'];

	/* Chuyển mảng dữ liệu thành Json và trả nó về */
	echo json_encode($array);
?>
