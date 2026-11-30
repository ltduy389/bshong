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
		}
		else trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	if(!isset($_SESSION)) { session_start(); }

	/**
	 * Post field 
	 */
	if(isset($_POST["_mathuoc"])) $mathuoc = $_POST["_mathuoc"]; else $mathuoc = "";
	if(isset($_POST["_tenthuoc"])) $tenthuoc = $_POST["_tenthuoc"]; else $tenthuoc = "";
	if(isset($_POST["_tengoc"])) $tengoc = $_POST["_tengoc"]; else $tengoc = "";
	if(isset($_POST["_hamluong"])) $hamluong = $_POST["_hamluong"]; else $hamluong = "";
    if(isset($_POST["_donvi"])) $donvi = $_POST["_donvi"]; else $donvi = "";
    if(isset($_POST["_dongia"])) $dongia = $_POST["_dongia"]; else $dongia = "";
	if(isset($_POST["_loai_sql"])) $loai_sql = $_POST["_loai_sql"]; else $loai_sql = "";
	if(isset($_SESSION["MaNguoiDung_TYT8051913"])) $mand = $_SESSION["MaNguoiDung_TYT8051913"]; else $mand = "";

	/**
	 * Set field 
	 */
	$dmthuoc = new oppinc();
	$dmthuoc->Set_tableName("pk_dmthuoc");
	$dmthuoc->Set_tableNameKey("mathuoc");
	$dmthuoc->Set_tableKey("TH");
	$dmthuoc->Set_Field("mathuoc", $mathuoc);
	$dmthuoc->Set_Field("tenthuoc", $tenthuoc);
	$dmthuoc->Set_Field("tengoc", $tengoc);
	$dmthuoc->Set_Field("hamluong", $hamluong);
	$dmthuoc->Set_Field("donvi", $donvi);
    $dmthuoc->Set_Field("dongia", $dongia);
	if($mathuoc == ""){
		$kq = $dmthuoc->Add(); 
		if($kq){
			echo "TRUE";
		}
		else echo "ERROR_ADD";
	}
	else if($mathuoc != ""){
		$kq = $dmthuoc->Update();
		if($kq){
			echo $mathuoc;
		}
		else echo "ERROR_UPDATE";
	}
	else echo "ERROR";
