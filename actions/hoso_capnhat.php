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
		}
		else trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	if(!isset($_SESSION)) { session_start(); }
	function doingaybang4($ngaydb){
		$arry1 = explode('/',$ngaydb);
	 return $arry1[2]."-".$arry1[1]."-".$arry1[0]." ".date('H:i:s');
	} 
	/**
	 * Post field 
	 */
	if(isset($_POST["_mahs"])) $mahs = $_POST["_mahs"]; else $mahs = "";
	if(isset($_POST["_mabn"])) $mabn = $_POST["_mabn"]; else $mabn = "";
	if(isset($_POST["_ngaykham"])) $ngaykham = doingaybang4($_POST["_ngaykham"]); else $ngaykham = "0000-00-00";
	if(isset($_POST["_mabs"])) $mabs = $_POST["_mabs"]; else $mabs = "";
	if(isset($_POST["_songayuong"])) $songayuong = $_POST["_songayuong"]; else $songayuong = "";
	if(isset($_POST["_tinhtrang"])) $tinhtrang = $_POST["_tinhtrang"]; else $tinhtrang = "0";
	if(isset($_POST["_ngaytaikham"])) $ngaytaikham = doingaybang4($_POST["_ngaytaikham"]); else $ngaytaikham = "0000-00-00";
	if(isset($_POST["_loidan"])) $loidan = $_POST["_loidan"]; else $loidan = "";
	if(isset($_POST["_chandoan"])) $chandoan = $_POST["_chandoan"]; else $chandoan = "";
	if(isset($_POST["_loai_sql"])) $loai_sql = $_POST["_loai_sql"]; else $loai_sql = "";
	if(isset($_POST["_tongtien"]) && $_POST["_tongtien"]>0) $tongtien = $_POST["_tongtien"]; else $tongtien = "0";
	if(isset($_POST["_tiensubenh"])) $tiensubenh = $_POST["_tiensubenh"]; else $tiensubenh = "";
	if(isset($_POST["_tiensugiadinh"])) $tiensugiadinh = $_POST["_tiensugiadinh"]; else $tiensugiadinh = "";
	if(isset($_POST["_tiensubanthan"])) $tiensubanthan = $_POST["_tiensubanthan"]; else $tiensubanthan = "";
	if(isset($_POST["_diungvoithuoc"])) $diungvoithuoc = $_POST["_diungvoithuoc"]; else $diungvoithuoc = "";
	if(isset($_POST["_lydokham"])) $lydokham = $_POST["_lydokham"]; else $lydokham = "";
	if(isset($_POST["_benhsu"])) $benhsu = $_POST["_benhsu"]; else $benhsu = "";
	if(isset($_POST["_mach"])) $mach = $_POST["_mach"]; else $mach = "";
	if(isset($_POST["_nhietdo"])) $nhietdo = $_POST["_nhietdo"]; else $nhietdo = "";
	if(isset($_POST["_huyetap"])) $huyetap = $_POST["_huyetap"]; else $huyetap = "";
	if(isset($_POST["_cannang"])) $cannang = $_POST["_cannang"]; else $cannang = "";
	if(isset($_POST["_chieucao"])) $chieucao = $_POST["_chieucao"]; else $chieucao = "";
	if(isset($_POST["_bmi"])) $bmi = $_POST["_bmi"]; else $bmi = "";
	if(isset($_POST["_nhiptho"])) $nhiptho = $_POST["_nhiptho"]; else $nhiptho = "";
	if(isset($_SESSION["MaNguoiDung_TYT8051913"])) $mand = $_SESSION["MaNguoiDung_TYT8051913"]; else $mand = "";

	/**
	 * Set field 
	 */

	 
	$pk_hoso = new oppinc();
	$pk_hoso->Set_tableName("pk_hoso");
	$pk_hoso->Set_tableNameKey("mahs");
	$pk_hoso->Set_tableKey("HS");
	$pk_hoso->Set_Field("mahs", $mahs);	
	$pk_hoso->Set_Field("mabn", $mabn);
	$pk_hoso->Set_Field("ngaykham", $ngaykham);
	$pk_hoso->Set_Field("mabs", $mabs);
	$pk_hoso->Set_Field("songayuong", $songayuong);
	$pk_hoso->Set_Field("ngaytaikham", $ngaytaikham);
	$pk_hoso->Set_Field("loidan", $loidan);
	$pk_hoso->Set_Field("chandoan", $chandoan);
	$pk_hoso->Set_Field("tongtien", $tongtien);
	$pk_hoso->Set_Field("tinhtrang", $tinhtrang);
	$pk_hoso->Set_Field("lydokham", $lydokham);
	$pk_hoso->Set_Field("mach", $mach);
	$pk_hoso->Set_Field("nhietdo", $nhietdo);
	$pk_hoso->Set_Field("huyetap", $huyetap);
	$pk_hoso->Set_Field("cannang", $cannang);
	$pk_hoso->Set_Field("chieucao", $chieucao);
	$pk_hoso->Set_Field("bmi", $bmi);
	$pk_hoso->Set_Field("nhiptho", $nhiptho);

	if($mahs == ""){
		$id = new LayID();
		$mahs = $id->LayID('HS');	
		$pk_hoso->Set_Field("mahs", $mahs);		
		$kq = $pk_hoso->Add(); 
		if($mahs != '') {
			$pk_benhnhan = new donthuoc();
			$pk_benhnhan->Set_mahs($mahs);	 
			$pk_benhnhan->TaoBangDonThuoc();
		}
		if($kq){
			echo $mahs;
		}
		else echo "ERROR_ADD";
	}
	else if($mahs != ""){
		$kq = $pk_hoso->Update();
		
		$pk_benhnhan = new oppinc();
		$pk_benhnhan->Set_tableName("pk_benhnhan");
		$pk_benhnhan->Set_tableNameKey("id");
		$pk_benhnhan->Set_Field("id", $mabn);		
		$pk_benhnhan->Set_Field("mahsgannhat", $mahs);		
		$pk_benhnhan->Set_Field("tiensubenh", $tiensubenh);		
		$pk_benhnhan->Set_Field("tiensubanthan", $tiensubanthan);		
		$pk_benhnhan->Set_Field("tiensugiadinh", $tiensugiadinh);		
		$pk_benhnhan->Set_Field("diungvoithuoc", $diungvoithuoc);		
		$pk_benhnhan->Set_Field("ngaykhamgannhat", $ngaykham);		
		$pk_benhnhan->Set_Field("benhsu", $benhsu);		
		$pk_benhnhan->Update();
		if($kq){
			echo $mahs;
		}
		else echo "ERROR_UPDATE";
	}
	else echo "ERROR";
