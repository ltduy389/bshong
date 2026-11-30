<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 12/30/2019 10:41:16 AM
	 */

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}
		else trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	if(!isset($_SESSION)) { session_start(); }
	function doingaybang4($ngaydb){		
		$arry = explode(' ',$ngaydb);
		$arry1 = explode('/',$arry[0]);
		return $arry1[2]."-".$arry1[1]."-".$arry1[0]." ".$arry[1];
	} 
	/**
	 * Post field 
	 */
	if(isset($_POST["_hoten"])) $hoten = addslashes($_POST["_hoten"]); else $hoten = "";
	if(isset($_POST["_user"])) $user = $_POST["_user"]; else $user = "";
	if(isset($_POST["_matkhau"])) $matkhau = addslashes($_POST["_matkhau"]); else $matkhau = "";


	/**
	 * Set field 
	 */
	$pk_sieuam = new oppinc();
	$pk_sieuam->Set_tableName("pk_nguoidung");
	$pk_sieuam->Set_tableNameKey("manguoidung");
	$pk_sieuam->Set_tableKey("ND");
	$pk_sieuam->Set_Field("matkhau", base64_encode($user."LEODUY".$matkhau));
	$pk_sieuam->Set_Field("tennguoidung", $hoten);


	if($mavks == ""){

		$pk_sieuam->Set_Field("manguoidung", $user);
		$kq = $pk_sieuam->Add(); 
		if($kq){
			echo $mavks;
		}
		else echo "ERROR_ADD";
	}
	else if($mavks != ""){
		$kq = $pk_sieuam->Update();
		if($kq){
			echo $mavks;
		}
		else echo "ERROR_UPDATE";
	}
	else echo "ERROR";
