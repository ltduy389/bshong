<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/24/2019 9:44:49 AM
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
	if(isset($_POST["_madt"])) $madt = $_POST["_madt"]; else $madt = "";
	if(isset($_POST["_mahs"])) $mahs = $_POST["_mahs"]; else $mahs = "";
	if(isset($_POST["_mathuoc"])) $mathuoc = $_POST["_mathuoc"]; else $mathuoc = "";
	if(isset($_POST["_tenthuoc"])) $tenthuoc = $_POST["_tenthuoc"]; else $tenthuoc = "";
	if(isset($_POST["_donvi"])) $donvi = $_POST["_donvi"]; else $donvi = "";
	if(isset($_POST["_cachdung"])) $cachdung = $_POST["_cachdung"]; else $cachdung = "";
	if(isset($_POST["_soluong"])) $soluong = $_POST["_soluong"]; else $soluong = "";
	if(isset($_POST["_dongia"])) $dongia = $_POST["_dongia"]; else $dongia = "0";
	if(isset($_POST["_mabs"])) $mabs = $_POST["_mabs"]; else $mabs = "";
	if(isset($_POST["_mabs"])) $mabs = $_POST["_mabs"]; else $mabs = "";
	if(isset($_POST["_loai_sql"])) $loai_sql = $_POST["_loai_sql"]; else $loai_sql = "";
	if(isset($_SESSION["MaNguoiDung_TYT8051913"])) $mand = $_SESSION["MaNguoiDung_TYT8051913"]; else $mand = "";

	/**
	 * Set field 
	 */
	$table = "pk_donthuoc".substr($mahs,2,2).'20'.substr($mahs,4,2);
	 
	$donthuoc = new oppinc();
	$donthuoc->Set_tableName($table);
	$donthuoc->Set_tableNameKey("madt");
	$donthuoc->Set_tableKey("DT");
	$donthuoc->Set_Field("madt", $madt);
	$donthuoc->Set_Field("mahs", $mahs);
	$donthuoc->Set_Field("mathuoc", $mathuoc);
	$donthuoc->Set_Field("tenthuoc", $tenthuoc);
	$donthuoc->Set_Field("donvi", $donvi);
	$donthuoc->Set_Field("cachdung", $cachdung);
	$donthuoc->Set_Field("soluong", $soluong);
	$donthuoc->Set_Field("dongia", $dongia);
	$donthuoc->Set_Field("mabs", $mabs);

	if($madt == ""){
		$kiemtra_tontai = new donthuoc();
		$kiemtra_tontai->Set_table($table);
		$kiemtra_tontai->Set_mahs($mahs);
		$kiemtra_tontai->Set_mathuoc($mathuoc);
		$data_kiemtra = $kiemtra_tontai->KiemTraThuocTonTaiTrongToa();
		if($data_kiemtra != false && isset($data_kiemtra[0]['tenthuoc'])==true ) $tontai = 1 ; else   $tontai = 0 ;
		if($tontai==0){
				$kq = $donthuoc->Add(); 		
				if($kq){
					echo 'TRUE';
				}
				else echo "ERROR_ADD";
		}else echo "Thuốc <b>".$data_kiemtra[0]['tenthuoc']."</b> đã tồn tại trong toa !<br> vui lòng kiểm tra lại !";
	}
	else if($madt != ""){
		$kq = $donthuoc->Update();
		if($kq){
			echo $madt;
		}
		else echo "ERROR_UPDATE";
	}
	else echo "ERROR";
