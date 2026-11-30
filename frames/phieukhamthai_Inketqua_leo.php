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
	require_once '../classes/qvDataLaravels.php';
	$thongtincoso = new thongtinphongkham();
	$datacoso = $thongtincoso->LayDanhSach();
	$tencoso = $datacoso[0]['tenphongkham'];
	$diachicoso = $datacoso[0]['diachiphongkham'];
	$tell = $datacoso[0]['tell'];
	$icon = $datacoso[0]['icon'];
	$tenbacsi = $datacoso[0]['tenbacsi'];
	$icon = "<img style='width:1.8cm' src='".$icon."' >";
	$mahs = $_GET['mahs'];
	if(!isset($_GET['in'])) $in = 1;
	else $in = 0;
	//$mahs = 'HS032500000018';
	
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
	$ngaykham = $dataThongTinHoSo[0]['ngaykham'];
	if($ngaykham != ''){
		$array_ngaytai = explode(' ',$ngaykham);	
		$array_ngaytai = explode('-',$array_ngaytai[0]);	
		$ngaykham = 'Ngày '.$array_ngaytai[2].' tháng '.$array_ngaytai[1].' năm '.$array_ngaytai[0];		
	}	
	
	
	$datapk = pkphieukhamphusan::where('mahs',$mahs)->first();
	$file_name_qr = '../QRimg/ID'.$dataThongTinHoSo[0]['id'].'.png';
	if (!file_exists($file_name_qr)) { QRcode::png($dataThongTinHoSo[0]['id'],$file_name_qr  , 'M', 2, 2); 	}
?>
<?php if($in == 1){ ?>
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
<script>
	$(function()
	{ 
		$('#a4').print();
		//jAlert('ok');
	//	setTimeout(function(){close();},1000);
	
	})
</script>
<?php } ?>
<style>
	@media print {
		* {
			-webkit-print-color-adjust: exact;
			/*Chrome and Safari*/
			-moz-print-color-adjust: exact;
			-ms-print-color-adjust: exact;
			-o-print-color-adjust: exact;
		}
	}
</style>
<div id="a4" style="width: 20cm;  height:28.7cm;  font-size: 12pt; font-family: Times New Roman;background:#FFFFFF">

    <div style='width:100%; margin:auto' >
        <table width="100%" border="0" style=' font-size: 10pt;'>
            <tr width="100%" style="color:#0177B7">
                <td ><?php echo $icon; ?></td>
                <td style="border-bottom:2px #0177B7 solid">
                    <label><?php echo mb_strtoupper($tencoso, 'UTF-8'); ?></label>
                        </br>Địa chỉ: <?php echo $diachicoso; ?>
                        </br>ĐT: <?php echo $tell; ?>
                </td>
                <td style="border-bottom:2px #0177B7 solid">
					<img src='<?php echo $file_name_qr ?>' ><br>IDBN: <b><?php echo $dataThongTinHoSo[0]['id'] ?><br>DTID: <b><?php echo $dataThongTinHoSo[0]['idhs'] ?></b>
				</td>
            </tr>
        </table>
        <br>
        <table width="100%" border='0' cellpadding="0" cellspacing="0">
            <tr style="width:100%" align="center">
                <td colspan="6" style="color:red; font-size:16pt"><b>PHIẾU KHÁM THAI</b></td>
            </tr>
		</table>
		 <table width="100%" border='0' cellpadding="0" cellspacing="0">
            <tr style="width:100%">
                <td style="width:15%; font-weight:bold">Họ tên:</td>
                <td style='width:40%'><?php echo mb_strtoupper( $dataThongTinHoSo[0]['hotenbn'], 'UTF-8'); ?></td>
                <td style="width:13%; font-weight:bold">Năm sinh:</td>
                <td><?php echo $dataThongTinHoSo[0]['ngaysinh']; ?></td>
                <td style="width:13%; font-weight:bold">Giới tính:</td>
                <td align="left"><?php echo 'Nữ'; ?></td>
            </tr>
		</table>
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
            <tr style="width:100%">
                <td style="width:15%; font-weight:bold">Địa chỉ:</td>
                <td colspan="5" style="width:85%;"><?php echo $dataThongTinHoSo[0]['diachi']; ?></td>
            </tr>
		</table>
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
            <tr style="width:100%">
                <td style="width:15%; font-weight:bold">Ngày dự sanh:</td>
                <td style="width:25%";><?php   if(isset($datapk->ngaydusanh))  echo $datapk->ngaydusanh; ?></td>
                <td style='font-weight:bold;width:15%;'>Tuổi thai:</td>
                <td  style="width:85%;"><?php   if(isset($datapk->tuoithai))  echo $datapk->tuoithai; ?></td>
            </tr>			
        </table>
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'><u><i>LÝ DO KHÁM:</i></u></label>
				</td>
				<td><?php echo $dataThongTinHoSo[0]['lydokham']; ?></td>
			</tr>
		</table>
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'><u><i>TIỂN SỬ:</i></u></label>
				</td>
				<td colspan='3'></td>
			</tr>
			<tr>
				<td style='vertical-align: text-top; width:80px;padding-left:10px'>
					<label >Gia đình:</label>
				</td>
				<td>
					<?php echo $dataThongTinHoSo[0]['tiensugiadinh']; ?>
				</td>
				<td style='vertical-align: text-top; width:80px'>
					<label >Khác:</label>
				</td>
				<td>
					<?php echo $dataThongTinHoSo[0]['tiensubenh']; ?>
				</td>				
			</tr>	
			<tr>
				<td style='vertical-align: text-top; width:80px;padding-left:10px'>
					<label >Bản thân:</label>
				</td>
				<td colspan='3'>
				<?php echo nl2br($dataThongTinHoSo[0]['tiensubanthan']); ?>
				</td>
			</tr>			
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'><u>BỆNH SỬ:</u></label>
				</td>
				<td><?php echo $dataThongTinHoSo[0]['benhsu']; ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'><u>KHÁM TỔNG QUÁT:</u></label>
				</td>
			</tr>
		</table>	
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px'>- Mạch:</td>
				<td style='width:120px'><label><?php echo $dataThongTinHoSo[0]['mach'] ?></label>l/p</td>
				<td style='width:100px'>- Huyết áp:</td>
				<td style='width:120px'><label><?php echo $dataThongTinHoSo[0]['huyetap'] ?></label>mmHg</td>
				<td style='width:100px'>- Nhiệt độ:</td>
				<td><label><?php echo $dataThongTinHoSo[0]['nhietdo'] ?></label> &#870; C</td>
			</tr>
		</table>
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px'>- Nhịp thở:</td>
				<td style='width:120px'><label><?php echo $dataThongTinHoSo[0]['nhiptho'] ?></label> l/p</td>
				<td style='width:100px'>- Cân nặng:</td>
				<td style='width:120px'><label><?php echo $dataThongTinHoSo[0]['cannang'] ?></label> Kg</td>
				<td style='width:100px'>- Chiều cao:</td>
				<td><label><?php echo $dataThongTinHoSo[0]['chieucao'] ?></label> Cm</td>
				<td style='width:50px'>- BMI:</td>
				<td><?php if($dataThongTinHoSo[0]['cannang'] != '' && $dataThongTinHoSo[0]['chieucao'] != '') echo  round((int)$dataThongTinHoSo[0]['cannang']/ (((int)$dataThongTinHoSo[0]['chieucao']/100) * ((int)$dataThongTinHoSo[0]['chieucao']/100))) ?></label></td>
			</tr>
		</table>
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px;vertical-align: text-top;'>- Tổng trang:</td>
				<td style='width:270px;'><?php  if(isset($datapk->tongtrang))  echo $datapk->tongtrang ?></td>
				<td style='width:100px;vertical-align: text-top;'>- Tim:</td>
				<td><?php  if(isset($datapk->tim))  echo $datapk->tim ?></td>
			</tr>
		</table>
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px;vertical-align: text-top;'>- Phổi:</td>
				<td style='width:270px;'><?php  if(isset($datapk->phoi))  echo $datapk->phoi ?></td>
				<td style='width:100px;vertical-align: text-top;'>- Bụng:</td>
				<td><?php  if(isset($datapk->bung))   echo $datapk->bung ?></td>
			</tr>
		</table>
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'><u>KHÁM SẢN:</u></label>
				</td>
			</tr>
		</table>
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:110px;vertical-align: text-top;'>Bề cao tử cung:</td>
				<td style='width:270px;'><label ><?php  if(isset($datapk->becaotucung)) echo $datapk->becaotucung ?></label> Cm</td>
				<td>Cơn gò:</td>
				<td ><label ><?php  if(isset($datapk->cogo)) echo $datapk->cogo ?></label> cơn/phút</td>
			</tr>
		</table>
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px;vertical-align: text-top;'>Tim thai:</td>
				<td style='width:280px;'><label ><?php  if(isset($datapk->timthai1)) echo $datapk->timthai1 ?></label> lần/phút</td>
				<td style='width:100px;vertical-align: text-top;'>Tim thai 2:</td>
				<td ><label ><?php  if(isset($datapk->timthai2)) echo $datapk->timthai2 ?></label> lần/phút</td>
			</tr>
		</table>		
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px;vertical-align: text-top;'>Âm hộ:</td>
				<td  style='width:280px;'><?php if(isset($datapk->amho))  echo $datapk->amho ?></td>
				<td style='width:100px;vertical-align: text-top;'>Âm đạo:</td>
				<td><?php if(isset($datapk->amdao))  echo $datapk->amdao ?></td>
			</tr>
		</table>
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px;vertical-align: text-top;'>Cổ tử cung:</td>
				<td  style='width:280px;'><?php  if(isset($datapk->cotucung)) echo $datapk->cotucung ?></td>
				<td style='width:100px;vertical-align: text-top;'>Ngôi:</td>
				<td><?php  if(isset($datapk->ngoithai)) echo $datapk->ngoithai ?></td>
			</tr>
		</table>	
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100px;vertical-align: text-top;'>Ối:</td>
				<td  style='width:280px;'><?php if(isset($datapk->oi)) echo $datapk->oi ?></td>
				<td style='width:100px;vertical-align: text-top;'>Khung chậu:</td>
				<td><?php if(isset($datapk->khungchau)) echo $datapk->khungchau ?></td>
			</tr>
		</table>	
		<table width="100%"  border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:180px;vertical-align: text-top;'>Yêu tố nguy cơ:</td>
				<td colspan='3'><?php if(isset($datapk->yeutonguyco)) echo $datapk->yeutonguyco ?></td>
			</tr>
		</table>
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:180px'>
					<label style='font-weight:bold;'>CÁC CHỈ ĐỊNH CLS:</label>
				</td>
				<td><?php if(isset($datapk->chidinh)) echo $datapk->chidinh; ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'>CHẨN ĐOÁN:</label>
				</td>
				<td><?php echo $dataThongTinHoSo[0]['chandoan']; ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:180px'>
					<label style='font-weight:bold;'>HƯỚNG XỬ TRÍ:</label>
				</td>
				<td><?php  if(isset($datapk->huongxutri))  echo $datapk->huongxutri; ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'>TÒA THUỐC:</label>
				</td>
				<td><?php  if(isset($datapk->toathuoc)) echo $datapk->toathuoc; ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'>TÁI KHÁM:</label>
				</td>
				<td><?php  if(isset($datapk->taikham)) echo $datapk->taikham; ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:120px'>
					<label style='font-weight:bold;'>DĂN DÒ:</label>
				</td>
				<td><?php echo nl2br($dataThongTinHoSo[0]['loidan']); ?></td>
			</tr>
		</table>	
		<table width="100%" border='0' cellpadding="0" cellspacing="0">
			<tr>
				<td style='vertical-align: text-top; width:50%'></td>
				<td style='text-align: center'><i><?php echo $ngaykham ?></i></label>
					<br>
					<br>
					<br>
					<br>
					<br>
					<?php echo $tenbacsi ?>
				</td>
			</tr>
		</table>			
    </div>
</div>