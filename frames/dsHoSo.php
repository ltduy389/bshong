<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/29/2019 10:48:18 PM
	 */ 
	ob_start();
	session_start();
	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include('../function.php');
	function doingaybang4($ngaydb){
		$arry1 = explode(' ',$ngaydb);
	 $arry2 =  explode('-',$arry1[0]);  
	 $arry3 =  explode(':',$arry1[1]);  
	 return $arry2[2]."/".$arry2[1]."/".$arry2[0]." ".$arry3[0].":".$arry3[1];
	} 

	/* Lấy dữ liệu */

	if(isset($_POST["_mabn"])) $mabn = $_POST["_mabn"]; else $mabn = "";
	
	$hoso = new pk_hoso();
	$hoso->Set_mabn($mabn);

	$data_pk_hoso = $hoso->LayDanhSach();

	$n_data_pk_hoso = $data_pk_hoso == false ? 0 : count($data_pk_hoso);
	if($n_data_pk_hoso != 0){
			for($i=0;$i<$n_data_pk_hoso;$i++){

					$id = $data_pk_hoso[$i]['id'];
					$mahs = $data_pk_hoso[$i]['mahs'];
					$mabn = $data_pk_hoso[$i]['mabn'];
					$ngaykham = doingaybang4($data_pk_hoso[$i]['ngaykham']);
					$mabs = $data_pk_hoso[$i]['mabs'];
					$songayuong = $data_pk_hoso[$i]['songayuong'];
					$tinhtrang = $data_pk_hoso[$i]['tinhtrang'];
			?>
				<tr>
					<td onclick="XemChiTietHoSo('<?php echo $mahs ?>')" style='vertical-align:middle;text-align:center'><img  style='width:16px;cursor:pointer;' src='./images/iconfinder_navigate-right_60193.png' ></td>
					<td onclick="XemChiTietHoSo('<?php echo $mahs ?>')" style='width:80%' ><?php echo $ngaykham.' | <lable style="color:blue">'.$id.'</lable>' ?></td>
					<td style='vertical-align:middle;text-align:center'><img onclick="XoaHoSo('<?php echo $ngaykham ?>','<?php echo $mahs ?>')" style='width:16px;cursor:pointer;' src='./images/iconfinder_trash_100984_mini.png' ></td>
				</tr>
	<?php } 
	}	?>