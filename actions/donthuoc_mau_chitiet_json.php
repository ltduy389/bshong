<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 11/19/2019 4:01:04 PM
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
	if(isset($_POST["_madt_mau"])) $madt_mau = $_POST["_madt_mau"]; else $madt_mau = "";
	if(isset($_POST["_mahs"])) $mahs = $_POST["_mahs"]; else $mahs = "";
	if(isset($_POST["_mabs"])) $mabs = $_POST["_mabs"]; else $mabs = "";
	/* LOAD */
	$donthuoc_mau_chitiet = new donthuoc_mau_chitiet();
	$donthuoc_mau_chitiet->Set_madt($madt_mau);
	$data = $donthuoc_mau_chitiet->LayDanhSachDonMau_json();
	$ndata = $data == false ? 0:count($data);
	$songayke=0;
	if($ndata>0){
		
		$table = "pk_donthuoc".substr($mahs,2,2).'20'.substr($mahs,4,2);	 
		$donthuoc = new oppinc();
		$donthuoc->Set_tableName($table);
		$donthuoc->Set_tableNameKey("mahs");
		$donthuoc->Set_Field("mahs", $mahs);	
		$kq = $donthuoc->Del();
			for($i=0;$i<$ndata;$i++){
				$mathuoc = $data[$i]['mathuoc'];
				$tenthuoc = $data[$i]['tenthuoc'];
				$donvi = $data[$i]['donvi'];
				$cachdung = $data[$i]['cachdung'];
				$soluong = $data[$i]['soluong'];
				$dongia = $data[$i]['dongia'];
				$madt = '';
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
				$donthuoc->Add(); 	
			}
		$songayke=$data[0]['songayuong'];
	}
	echo $songayke;
	

?>
