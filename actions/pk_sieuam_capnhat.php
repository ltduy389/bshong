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
    require_once('../frames/database_xml_ketqua.php');
	if(!isset($_SESSION)) { session_start(); }
	function doingaybang4($ngaydb){		
		$arry = explode(' ',$ngaydb);
		$arry1 = explode('/',$arry[0]);
		return $arry1[2]."-".$arry1[1]."-".$arry1[0]." ".$arry[1];
	} 
	/**
	 * Post field 
	 */
	if(isset($_POST["_maphieusa"])) $maphieusa = $_POST["_maphieusa"]; else $maphieusa = "";
	if(isset($_POST["_ngaysa"])) $ngaysa = doingaybang4($_POST["_ngaysa"]); else $ngaysa = date('Y-m-d H:i:s');
	if(isset($_POST["_mabn"])) $mabn = $_POST["_mabn"]; else $mabn = "";
	if(isset($_POST["_vungmota"])) $vungmota = ($_POST["_vungmota"]); else $vungmota = "";
	if(isset($_POST["_ketluan"])) $ketluan = ($_POST["_ketluan"]); else $ketluan = "";
	if(isset($_POST["_nguoithuchien"])) $nguoithuchien = $_POST["_nguoithuchien"]; else $nguoithuchien = "";
	if(isset($_POST["_manguoithuchien"])) $manguoithuchien = $_POST["_manguoithuchien"]; else $manguoithuchien = "";
	if(isset($_POST["_tinhtrang"])) $tinhtrang = $_POST["_tinhtrang"]; else $tinhtrang = "";
	if(isset($_POST["_tenvungkhaosat"])) $tenvungkhaosat = $_POST["_tenvungkhaosat"]; else $tenvungkhaosat = "";
	if(isset($_POST["_loai_sql"])) $loai_sql = $_POST["_loai_sql"]; else $loai_sql = "";
	if(isset($_POST['_path_luuanhsa'])) $path_luuanhsa = $_POST['_path_luuanhsa']; else $path_luuanhsa = "";
	if(isset($_POST['_mavks'])) $mavks = $_POST['_mavks']; else $mavks = "";

if($maphieusa != ''){
    $sa2017_n =0;
    if($path_luuanhsa != '') 
	$sa2017_n = count($path_luuanhsa);
    $filename = $maphieusa;
    create_table($filename,array('base64code'));
    for($i=0;$i<$sa2017_n;$i++) add_data($filename,array($path_luuanhsa[$i]));
    $sa2017str = './ketqua/'.$maphieusa.'.xml';
	//echo $sa2017_n.'-';
}

	/**
	 * Set field 
	 */
	$pk_sieuam = new oppinc();
	$pk_sieuam->Set_tableName("pk_sieuam");
	$pk_sieuam->Set_tableNameKey("maphieusa");
	$pk_sieuam->Set_tableKey("SA");
	$pk_sieuam->Set_Field("maphieusa", $maphieusa);
	$pk_sieuam->Set_Field("ngaysa", $ngaysa);
	$pk_sieuam->Set_Field("mabn", $mabn);
	$pk_sieuam->Set_Field("vungmota", addslashes($vungmota));
	$pk_sieuam->Set_Field("ketluan", addslashes($ketluan));
	$pk_sieuam->Set_Field("nguoithuchien", $nguoithuchien);
	$pk_sieuam->Set_Field("manguoithuchien", $manguoithuchien);
	$pk_sieuam->Set_Field("tenvungkhaosat", $tenvungkhaosat);
	$pk_sieuam->Set_Field("mavks", $mavks);
	if($maphieusa == ""){
		$spam = new pk_sieuam();
		$spam->XoaphieuSpam();
		
		
		$idsa = new LayID(); 
		$maphieusa = $idsa->LayID('SA');
		$pk_sieuam->Set_Field("maphieusa", $maphieusa);
		$kq = $pk_sieuam->Add(); 
		if($kq){
			echo $maphieusa;
		}
		else echo "ERROR_ADD";
	}
	else if($maphieusa != ""){
		$pk_sieuam->Set_Field("tinhtrang", '1');
		$kq = $pk_sieuam->Update();
		if($kq){
			echo $maphieusa;
		}
		else echo "ERROR_UPDATE";
	}
	else echo "ERROR";
