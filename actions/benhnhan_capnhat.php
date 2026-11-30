<?php
	/**
	 * File du?c t?o b?i Võ Van Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty C? ph?n LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/19/2019 2:32:38 PM
	 */

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}
		else trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");



	/**
	 * Post field 
	 */
	if(isset($_POST["_mabn"])) $mabn = $_POST["_mabn"]; else $mabn = "";
	if(isset($_POST["_hotenbn"])) $hotenbn = mb_strtoupper($_POST["_hotenbn"],'UTF-8'); else $hotenbn = "";
	if(isset($_POST["_hotenbn"]) && $_POST["_hotenbn"] != ''){ $array_tenbn = explode(' ',$_POST["_hotenbn"]); $tenbn =  mb_strtoupper($array_tenbn[count($array_tenbn)-1],'UTF-8');  } else $tenbn = "";
	if(isset($_POST["_diachi"])) $diachi = $_POST["_diachi"]; else $diachi = "";
	if(isset($_POST["_gioitinh"])) $gioitinh = $_POST["_gioitinh"]; else $gioitinh = "";
	if(isset($_POST["_ngaysinh"])) $ngaysinh = ($_POST["_ngaysinh"]); else $ngaysinh = "";
	if(isset($_POST["_mahsgannhat"])) $mahsgannhat = $_POST["_mahsgannhat"]; else $mahsgannhat = "";
	if(isset($_POST["_tiensubenh"])) $tiensubenh = $_POST["_tiensubenh"]; else $tiensubenh = "";
	if(isset($_POST["_diungvoithuoc"])) $diungvoithuoc = $_POST["_diungvoithuoc"]; else $diungvoithuoc = "";
	if(isset($_POST["_sodienthoai"])) $sodienthoai = $_POST["_sodienthoai"]; else $sodienthoai = "";
	if(isset($_POST["_cccd"])) $cccd = $_POST["_cccd"]; else $cccd = "";
	if(isset($_POST["_loai_sql"])) $loai_sql = $_POST["_loai_sql"]; else $loai_sql = "";

//	echo $mabn;
	/**
	 * Set field 
	 */
	if($mabn == ""){
		$benhnhan = new oppinc();
		$benhnhan->Set_tableName("pk_benhnhan");
		$benhnhan->Set_tableNameKey("mabn");
		$benhnhan->Set_tableKey("BN");
		$benhnhan->Set_Field("mabn", $mabn);
		$benhnhan->Set_Field("hotenbn", $hotenbn);
		$benhnhan->Set_Field("diachi", $diachi);
		$benhnhan->Set_Field("gioitinh", $gioitinh);
		$benhnhan->Set_Field("ngaysinh", $ngaysinh);
		$benhnhan->Set_Field("mahsgannhat", $mahsgannhat);
		$benhnhan->Set_Field("ngaykhamgannhat", date('Y-m-d H:i:s'));
		$benhnhan->Set_Field("tiensubenh", $tiensubenh);
		$benhnhan->Set_Field("diungvoithuoc", $diungvoithuoc);
		$benhnhan->Set_Field("sodienthoai", $sodienthoai);
		$benhnhan->Set_Field("cccd", $cccd);
		$benhnhan->Set_Field("ten", $tenbn);
		
		$cls_benhnhan = new benhnhan();
		$cls_benhnhan ->Set_hotenbn($hotenbn); 
		$cls_benhnhan ->Set_gioitinh($gioitinh); 
		$cls_benhnhan ->Set_ngaysinh($ngaysinh); 
		$cls_benhnhan ->Set_diachi($diachi); 
		$data_kiemtra = $cls_benhnhan ->LayDanhSach();
		$n_data_kiemtra = $data_kiemtra == false ? 0:count($data_kiemtra);
		if($n_data_kiemtra ==0){
			$kq = $benhnhan->Add(); 
			if($kq){
				echo 'TRUE';
			}
			else echo "ERROR";
		}else echo "B?nh nhân dã t?n t?i ! vui lòng ki?m tra l?i !";
	}
	else if($mabn != ""){
		$benhnhan = new oppinc();
		$benhnhan->Set_tableName("pk_benhnhan");
		$benhnhan->Set_tableNameKey("id");
		$benhnhan->Set_tableKey("BN");
		$benhnhan->Set_Field("id", $mabn);
		$benhnhan->Set_Field("hotenbn", $hotenbn);
		$benhnhan->Set_Field("diachi", $diachi);
		$benhnhan->Set_Field("gioitinh", $gioitinh);
		$benhnhan->Set_Field("ngaysinh", $ngaysinh);
		$benhnhan->Set_Field("sodienthoai", $sodienthoai);
		$benhnhan->Set_Field("ten", $tenbn);
		$benhnhan->Set_Field("cccd", $cccd);
		$kq = $benhnhan->Update();
		if($kq){
			echo 'TRUE';
		}
		else echo "ERROR";
	}
	else echo "ERROR";
