<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/29/2019 10:48:18 PM
	 */ 

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	function doingaybang4($ngaydb){
		$arry1 = explode(' ',$ngaydb);
	 $arry2 =  explode('-',$arry1[0]);  
	 $arry3 =  explode(':',$arry1[1]);  
	 return $arry2[2]."/".$arry2[1]."/".$arry2[0].' '.$arry1[1];
	} 
	/* POST */
	if(isset($_POST["_maphieusa"])) $maphieusa = $_POST["_maphieusa"]; else $maphieusa = "";

	/* LOAD */
	$pk_hoso = new oppinc();
	$pk_hoso->Set_tableName("pk_xquang");
	$pk_hoso->Set_tableNameKey("maphieuxq");
	$pk_hoso->Set_Field("maphieuxq", $maphieusa);
	$data = $pk_hoso->LoadList();

	/* JSON */
	$array = array();
	$array['maphieusa'] = $data[0]['maphieuxq'];
	$array['mabn'] = $data[0]['mabn'];
	$array['ngaysa'] = doingaybang4($data[0]['ngaysa']);
	$array['ketluan'] = $data[0]['ketluan'];
	$array['vungmota'] = $data[0]['vungmota'];
	$array['mavks'] = $data[0]['mavks'];
	/* Chuyển mảng dữ liệu thành Json và trả nó về */
	echo json_encode($array);
?>
