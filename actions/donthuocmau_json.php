<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/19/2019 2:32:38 PM
	 */ 

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
?>
	<option value=''></option>
<?php 
	$dtmau = new donthuoc_mau();
	$dmmau_data = $dtmau->DMDonMau(); 
	$ndmmau_data = $dmmau_data == false ? 0:count($dmmau_data); 
	for($i=0;$i<$ndmmau_data;$i++){ 
?> 
		<option value='<?php echo $dmmau_data[$i]['madt'] ?>' ><?php echo $dmmau_data[$i]['tendonmau']." | Đơn ".$dmmau_data[$i]['songayuong']." ngày" ?></option>
<?php 
	}
?>
