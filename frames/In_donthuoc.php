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
	include("../function.php");
	include('../phpqrcode/qrlib.php'); 
	$thongtincoso = new thongtinphongkham();
	$datacoso = $thongtincoso->LayDanhSach();
	$tencoso = $datacoso[0]['tenphongkham'];
	$diachicoso = $datacoso[0]['diachiphongkham'];
	$tell = $datacoso[0]['tell'];
	$icon = $datacoso[0]['icon'];
	$tenbacsi = $datacoso[0]['tenbacsi'];
	$icon = "<img style='width:1.8cm' src='".$icon."' >";
	$mahs = $_GET['mahs'];
	
	$hoso = new pk_hoso();
	$hoso->Set_mahs($mahs);	
	$dataThongTinHoSo = $hoso->LayThongTinDonThuoc();	
	$ngaykham = $dataThongTinHoSo[0]['ngaykham'];
	$array_ngaykham = explode(' ',$ngaykham);	
	$array_ngaykham2 = explode('-',$array_ngaykham[0]);	

	$ngaytaikham = '';
	$ngaytai = $dataThongTinHoSo[0]['ngaytaikham'];
	if($ngaytai != ''){
		$array_ngaytai = explode(' ',$ngaytai);	
		$array_ngaytai = explode('-',$array_ngaytai[0]);	
		$ngaytaikham = $array_ngaytai[2].'/'.$array_ngaytai[1].'/'.$array_ngaytai[0];		
	}
	$pk_benhnhan = new donthuoc();
	$pk_benhnhan->Set_mahs($mahs);
	$data_donthuoc = $pk_benhnhan->LayDanhSachKeDon();
	$ndata = $data_donthuoc == false ? 0:count($data_donthuoc);	
	$max_ndata = $ndata > 7 ? $ndata:7;
	
	$file_name_qr = '../QRimg/ID'.$dataThongTinHoSo[0]['id'].'.png';
	if (!file_exists($file_name_qr)) { QRcode::png($dataThongTinHoSo[0]['id'],$file_name_qr  , 'M', 2, 2); 	}
?>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="stylesheet" type="text/css" href="../css/style.css" />
	<link rel="stylesheet" type="text/css" href="../css/stickytooltip.css" />
	<link rel="stylesheet" type="text/css" href="../css/jquery-ui.css" />
	<link rel="stylesheet" type="text/css" href="../css/jquery.alerts.css" />
	<link rel="icon" href="favicon.ico" type="image/x-icon" />
	<script type="text/javascript" src="../js/jquery-1.11.1.js"></script>
	<script type="text/javascript" src="../js/jquery-migrate-1.1.1.js"></script>
	<script type="text/javascript" src="../js/jquery.fixedheader-1.0.min.js"></script>
	<script type="text/javascript" src="../js/jquery-ui.js"></script>
	<script type="text/javascript" src="../js/jquery.validate.min.js"></script>
	<script type="text/javascript" src="../js/ckeditor/ckeditor.js"></script>
	<script type="text/javascript" src="../js/jquery.alerts.js"></script>
	<script type="text/javascript" src="../js/flies-obj-2.1.js"></script>
	<script type="text/javascript" src="../js/jquery.print.js"></script>
</head>

<div id='vungin' style='width:10cm; background-color:#FFFFFF;border:1px solid black;' >
	<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
		<tr>
			<td rowspan='4' style='vertical-align:top;text-align:center;width:1.3cm'><?php echo $icon ?></td>
			<td style='color:blue'><b><?php echo mb_strtoupper($tencoso,"UTF-8"); ?></b></td>
			<td></td>
			<td rowspan='4' style='vertical-align:top;text-align:center;'><img src='<?php echo $file_name_qr ?>' ><br>IDBN: <b><?php echo $dataThongTinHoSo[0]['id'] ?><br>DTID: <b><?php echo $dataThongTinHoSo[0]['idhs'] ?></b> </td>
		</tr>
		<tr>
			<td>ĐC: <?php echo $diachicoso; ?></td>
			<td></td>

		</tr>
		<tr>
			<td>Tell: <?php echo $tell; ?></td>
			<td></td>

		</tr>
		<tr>
			<td style='height:20px'></td>
			<td></td>
		</tr>
	</table>
 	<table style="margin-top:2px; width: 100%;font-size:10pt " border='0'  cellpadding="0" cellspacing="0">
		<tr>
			<td style='width:100%;text-align:center;font-size:14pt;color:red;font-weight:bold'>ĐƠN THUỐC</td>
		</tr>
	</table>
 	<table style="margin-top:2px; width: 100%;font-size:10pt " border='0'  cellpadding="0" cellspacing="0">
		<tr>
			<td  style='width:10%' colspan='2'>Họ tên:</td>
			<td style='width:45%;font-weight:bold; font-size:11pt'><?php echo $dataThongTinHoSo[0]['hotenbn'] ?></td>
			<td>Tuổi:</td>
			<td style='font-size:12pt'><?php echo $dataThongTinHoSo[0]['ngaysinh'] ?></td>
			<td>Giới tính:</td>
			<td  style='font-size:12pt'><?php if($dataThongTinHoSo[0]['gioitinh'] == 1) echo 'Nam'; else echo 'Nữ'; ?></td>
		</tr>
		<tr>
			<td  style='width:15%'>Địa chỉ:</td>
			<td colspan='5' ><?php echo $dataThongTinHoSo[0]['diachi'] ?></td>
		</tr>
		<tr>
			<td  style='width:15%'>Số ĐT</td>
			<td colspan='5'><?php echo $dataThongTinHoSo[0]['sodienthoai'] ?></td>
		</tr>
		<tr>
			<td style='width:18%'>Chẩn đoán:</td>
			<td colspan='5'  ><?php echo $dataThongTinHoSo[0]['chandoan'] ?></td>
		</tr>		
	</table>
	<br>	
	<table style="margin-top:2px; width: 100%;font-size:11pt " border='0'  cellpadding="0" cellspacing="0">
	<?php
		 for($i=0;$i<$max_ndata;$i++){ 
				if(isset($data_donthuoc[$i]['mahs'])) {$mahs = $data_donthuoc[$i]['mahs']; $stt = ($i+1).'. ';	 } else {$mahs ='';$stt = "";}
				if(isset($data_donthuoc[$i]['madt'])) {$madt = $data_donthuoc[$i]['madt'];  } else {$madt ='';}
				if(isset($data_donthuoc[$i]['mathuoc'])) $mathuoc = $data_donthuoc[$i]['mathuoc']; else $mathuoc ='';
				if(isset($data_donthuoc[$i]['tenthuoc'])) $tenthuoc = $data_donthuoc[$i]['tenthuoc']; else $tenthuoc ='';
				if(isset($data_donthuoc[$i]['donvi'])) $donvi = $data_donthuoc[$i]['donvi']; else $donvi ='';
				if(isset($data_donthuoc[$i]['cachdung'])) $cachdung = $data_donthuoc[$i]['cachdung']; else $cachdung ='';
				if(isset($data_donthuoc[$i]['soluong'])) $soluong = $data_donthuoc[$i]['soluong']; else $soluong ='';
							
		 ?>
			<tr class='tb_danhsach_tr' >
				<td  style="vertical-align:middle;text-align:center;width:3%;px"><?php echo $stt ?></td>
				<td  style="vertical-align:middle;padding-left:5px;font-size:14px"><?php echo $tenthuoc ?></td>
				<td  style="vertical-align:middle;text-align:center;;width:5%"><b><?php echo $soluong ?></b></td>
				<td  style="vertical-align:middle;text-align:center;;width:10%"><?php echo $donvi ?></td>
			</tr>
			<tr>
				<td colspan='4' style="vertical-align:top;padding-left:30px;height:25px"><i><?php echo $cachdung ?></i></td>				
			</tr>
		<?php } ?>			
	</table>
	<table style="margin-top:10px; width: 100%;font-size:11pt " border='0'  cellpadding="0" cellspacing="0">	
		<tr>
			<td>
				Ghi chú: Toa <b><?php echo $dataThongTinHoSo[0]['songayuong']  ?></b> ngày
			</td>
		</tr>
		<tr>
			<td>
				Lời dặn: <?php echo $dataThongTinHoSo[0]['loidan']  ?> 
			</td>
		</tr>
	</table>
	<table style="margin-top:2px; width: 100%;font-size:10pt " border='0'  cellpadding="0" cellspacing="0">	
		<tr>
			<td style='width:40%'></td>
			<td style='text-align:center'><i><?php echo 'Ngày '.$array_ngaykham2[2].' tháng '.$array_ngaykham2[1].' năm '.$array_ngaykham2[0] ?></i></td>
		</tr>
		<tr>
			<td style='width:40%'></td>
			<td style='text-align:center'>BÁC SĨ ĐIỀU TRỊ</td>
		</tr>
		<tr>
			<td style='width:40%'></td>
			<td style='text-align:center'><br><br><br><br><b><?php echo $tenbacsi ?></b></td>
		</tr>
	</table>
	<br>	
	<br>	
	<lable style='font-size:10pt'><i>Ngày tái khám <?php echo $ngaytaikham ?>, khi đi mang theo đơn này.!</i></lable>
</div>
<script>
	$(function()
	{ 
		$('#vungin').print();
		//jAlert('ok');
	//	setTimeout(function(){close();},1000);
	
	})
</script>