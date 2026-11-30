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
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});

	/**
	 * Post field 
	 */
	if(isset($_POST["_mavks"])) $mavks = $_POST["_mavks"]; else $mavks = "";
 	 
	$vks = new pk_vungkhaosatsieuam();

	if($mavks != ""){
		$kq = $vks->Xoa($mavks,'','','');
		if($kq) echo '';
		else echo "Xóa không thành công!";
	}
	else echo "Chưa chọn đối tượng cần xóa!<br/>Vui lòng kiểm tra lại!";
?>
