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
	if(isset($_POST["_mavks"])) $mavks = $_POST["_mavks"]; else $mavks = "";
	if(isset($_POST["_tenvks"])) $tenvks = $_POST["_tenvks"]; else $tenvks = "";
	if(isset($_POST["_motavks"])) $motavks = addslashes($_POST["_motavks"]); else $motavks = "";
	if(isset($_POST["_ketluan"])) $ketluan = $_POST["_ketluan"]; else $ketluan = "";

	/**
	 * Set field 
	 */
	$pk_sieuam = new oppinc();
	$pk_sieuam->Set_tableName("pk_vungkhaosatxquang");
	$pk_sieuam->Set_tableNameKey("mavks");
	$pk_sieuam->Set_tableKey("VKS");
	$pk_sieuam->Set_Field("mavks", $mavks);
	$pk_sieuam->Set_Field("tenvks", $tenvks);
	$pk_sieuam->Set_Field("motavks", $motavks);
	$pk_sieuam->Set_Field("ketluan", $ketluan);

	if($mavks == ""){
		$idsa = new LayID(); 
		$mavks = $idsa->LayID('VKS');
		$pk_sieuam->Set_Field("mavks", $mavks);
		$pk_sieuam->Set_Field("stt", '19');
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
