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
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});

	/**
	 * Post field 
	 */
	if(isset($_POST["_maphieusa"])) $maphieusa = $_POST["_maphieusa"]; else $maphieusa = "";

	/**
	 * Set field 
	 */
	$pk_hoso = new oppinc();
	$pk_hoso->Set_tableName("pk_xquang");
	$pk_hoso->Set_tableNameKey("maphieuxq");
	$pk_hoso->Set_Field("maphieuxq", $maphieusa);

	if($maphieusa != ""){
		$kq = $pk_hoso->Del();
		if($kq) echo '';
		else echo "Xóa không thành công!";
	}
	else echo "Chưa chọn đối tượng cần xóa!<br/>Vui lòng kiểm tra lại!";
?>
