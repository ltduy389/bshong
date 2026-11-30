<?php
	if (!isset($_SESSION)) session_start();
	require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
	if (!pk_namkhoa::dangNhap()) { http_response_code(403); echo 'Vui lòng đăng nhập lại.'; exit; }
	if (!isset($_GET['mahs']) || !pk_namkhoa::maHopLe($_GET['mahs'])) { http_response_code(400); echo 'Mã hồ sơ không hợp lệ.'; exit; }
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
	require_once '../classes/qvDataLaravels.php';

	$thongtincoso = new thongtinphongkham();
	$datacoso = $thongtincoso->LayDanhSach();
	$tencoso = $datacoso[0]['tenphongkham'];
	$diachicoso = $datacoso[0]['diachiphongkham'];
	$tell = $datacoso[0]['tell'];
	$icon = $datacoso[0]['icon'];
	$tenbacsi = $datacoso[0]['tenbacsi'];
	$icon = "<img style='width:1.2cm' src='".$icon."' >";
	$mahs = $_GET['mahs'];
	$phieukham = pkphieukhamphusan::where('mahs', $mahs)->first();
	$tablichsu = 'tab_phieukhamthai_lichsu';
	if (isset($phieukham->loai) && $phieukham->loai == 'khamphu') {
		$tablichsu = 'tab_phieukhamphu_lichsu';
	} elseif (isset($phieukham->loai) && $phieukham->loai == 'khamhiemmuon') {
		$tablichsu = 'tab_phieukhamhiemmuon_lichsu';
	} elseif (isset($phieukham->loai) && $phieukham->loai == 'khamnamkhoa') {
		$tablichsu = 'tab_phieukhamnamkhoa_lichsu';
	}
	
	$hoso = new pk_hoso();
	$hoso->Set_mahs($mahs);	
	$dataThongTinHoSo = $hoso->LayThongTinDonThuoc();	
	$ngaykham = $dataThongTinHoSo[0]['ngaykham'];
	$array_ngaykham = explode(' ',$ngaykham);	
	$array_ngaykham2 = explode('-',$array_ngaykham[0]);	

	$ngaytaikham = '';
	$ngaytai = $dataThongTinHoSo[0]['ngaytaikham'];
	if($ngaytai != ''){
		$array_ngaytai = explode(' ',$ngaykham);	
		$array_ngaytai = explode('-',$array_ngaykham[0]);	
		$ngaytaikham = $array_ngaytai[2].'/'.$array_ngaytai[1].'/'.$array_ngaytai[0];		
	}
	$pk_benhnhan = new donthuoc();
	$pk_benhnhan->Set_mahs($mahs);
	$data_donthuoc = $pk_benhnhan->LayDanhSachKeDon();
	$ndata = $data_donthuoc == false ? 0:count($data_donthuoc);	
	$max_ndata = $ndata > 7 ? $ndata:7;

?>
<table border='0' style='width:100%;'>
	<tr>
		<td class='sitebar' id="tab_phieukhamthai_lichsu" onclick="lichsushow('tab_phieukhamthai_lichsu')" style='width:130px;text-align:center'>Phiếu khám thai</td>
		<td class='sitetabs' id="tab_phieukhamphu_lichsu" onclick="lichsushow('tab_phieukhamphu_lichsu')" style='width:130px;text-align:center'>Phiếu khám Phụ</td>
		<td class='sitetabs' id="tab_phieukhamhiemmuon_lichsu" onclick="lichsushow('tab_phieukhamhiemmuon_lichsu')" style='width:170px;text-align:center'>Phiếu khám hiếm muộn</td>
		<td class='sitetabs' id="tab_donthuoc_lichsu" onclick="lichsushow('tab_donthuoc_lichsu')" style='width:100px;text-align:center'>Đơn thuốc</td>
		<td class='sitetabs' id="tab_phieukhamnamkhoa_lichsu" onclick="lichsushow('tab_phieukhamnamkhoa_lichsu')" style='width:150px;text-align:center'>Phiếu khám Nam khoa</td>
	</tr>
</table>
<div id="div_phieukhamthai_lichsu"  >
	<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
			<td style='width:30%'></td>
			<td style='text-align:right'>
				<img onclick="window.open('./frames/phieukhamthai_Inketqua_leo.php?mahs=<?php echo $mahs ?>', 'mywindow', 'width=800,height=800')" style='vertical-align:middle;cursor: pointer;'  src='./images/printv2.png' title='In lại' >
				<img onclick="Layphieukhamchitiet('<?php echo $mahs ?>')" style='vertical-align:middle;cursor: pointer;'  src='./images/compose.png' title='Chỉnh sửa' >
			</td>
	</table>	
	<iframe style="width: 100%;height:30cm; border:none" src="./frames/phieukhamthai_Inketqua_leo.php?mahs=<?= $mahs ?>&in=0"></iframe>
</div>
<div id="div_phieukhamphu_lichsu" style='display:none'>
	<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
			<td style='width:30%'></td>
			<td style='text-align:right'>
				<img onclick="window.open('./frames/phieukhamphukhoai_Inketqua_leo.php?mahs=<?php echo $mahs ?>', 'mywindow', 'width=800,height=800')" style='vertical-align:middle;cursor: pointer;'  src='./images/printv2.png' title='In lại' >
				<img onclick="Layphieukhamchitiet('<?php echo $mahs ?>')" style='vertical-align:middle;cursor: pointer;'  src='./images/compose.png' title='Chỉnh sửa' >
			</td>			
	</table>	
	<iframe style="width: 100%;height:30cm; border:none" src="./frames/phieukhamphukhoai_Inketqua_leo.php?mahs=<?= $mahs ?>&in=0"></iframe>
</div>
<div id="div_phieukhamhiemmuon_lichsu" style='display:none'>
	<table style="width: 100%;font-size:9pt" border='0' cellpadding="0" cellspacing="0">
		<tr>
			<td style='width:30%'></td>
			<td style='text-align:right'>
				<img onclick="window.open('./frames/phieukhamhiemmuon_Inketqua_leo.php?mahs=<?php echo $mahs ?>', 'mywindow', 'width=800,height=800')" style='vertical-align:middle;cursor:pointer;' src='./images/printv2.png' title='In lại'>
				<img onclick="Layphieukhamchitiet('<?php echo $mahs ?>')" style='vertical-align:middle;cursor:pointer;' src='./images/compose.png' title='Chỉnh sửa'>
			</td>
		</tr>
	</table>
	<iframe style="width:100%;height:30cm;border:none" src="./frames/phieukhamhiemmuon_Inketqua_leo.php?mahs=<?= $mahs ?>&in=0"></iframe>
</div>
<div id="div_phieukhamnamkhoa_lichsu" style="display:none">
	<?php if (isset($phieukham->loai) && $phieukham->loai === 'khamnamkhoa') { ?>
	<table style="width:100%;font-size:9pt" border="0" cellpadding="0" cellspacing="0">
		<tr>
			<td style="width:30%"></td>
			<td style="text-align:right">
				<img onclick="window.open('./frames/phieukhamnamkhoa_Inketqua_leo.php?mahs=<?php echo $mahs ?>', 'phieunamkhoa', 'width=900,height=900')" style="vertical-align:middle;cursor:pointer" src="./images/printv2.png" title="In phiếu nam khoa" alt="In phiếu nam khoa">
				<img onclick="Layphieukhamchitiet('<?php echo $mahs ?>')" style="vertical-align:middle;cursor:pointer" src="./images/compose.png" title="Chỉnh sửa phiếu nam khoa" alt="Chỉnh sửa phiếu nam khoa">
			</td>
		</tr>
	</table>
	<iframe title="Phiếu khám nam khoa" style="width:100%;height:30cm;border:none" src="./frames/phieukhamnamkhoa_Inketqua_leo.php?mahs=<?php echo $mahs ?>&amp;in=0"></iframe>
	<?php } else { ?>
	<p style="padding:10px">Hồ sơ này chưa có phiếu khám nam khoa đã lưu.</p>
	<?php } ?>
</div>
<script>lichsushow('<?php echo $tablichsu ?>');</script>
<div style='display:none' id='div_donthuoc_lichsu'>
	<div style='width:100%;'>
		<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
				<td style='width:30%'></td>
				<td style='text-align:right'>
					<img onclick='Indonthuoc("<?php echo $dataThongTinHoSo[0]['mahs'] ?>")' style='vertical-align:middle;cursor: pointer;'  src='./images/printv2.png' title='In lại đơn' >
					<img onclick='kedonthuoc_laytulichsu("<?php echo $dataThongTinHoSo[0]['mahs'] ?>","<?php echo $dataThongTinHoSo[0]['songayuong'] ?>")' style='vertical-align:middle;cursor: pointer;'  src='./images/paper.png' title='Lấy đơn thuốc củ' >
					<img onclick='Chinhsuadonthuoc("<?php echo $dataThongTinHoSo[0]['mahs'] ?>")' style='vertical-align:middle;cursor: pointer;'  src='./images/compose.png' title='Chỉnh sửa đơn' >
				</td>			
		</table>
	</div>
	<div  style='width:100%; background-color:#FFFFFF;border:1px solid black;top:-10px' >
		<table style="width: 100%;font-size:9pt " border='0'  cellpadding="0" cellspacing="0">
			<tr>
				<td rowspan='4' style='vertical-align:middle;text-align:center;width:1.3cm'><?php echo $icon ?></td>
				<td><b><?php echo mb_strtoupper($tencoso,"UTF-8"); ?></b></td>
				<td></td>
				<td>IDBN: <?php echo $dataThongTinHoSo[0]['id'].'<br>'; ?></td>
			</tr>
			<tr>
				<td>ĐC: <?php echo $diachicoso; ?></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td>Tell: <?php echo $tell; ?></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td></td>
				<td></td>
			</tr>
		</table>
		<table style="margin-top:10px; width: 100%;font-size:10pt " border='0'  cellpadding="0" cellspacing="0">
			<tr>
				<td style='width:100%;text-align:center;font-size:14pt;color:red;font-weight:bold'>ĐƠN THUỐC</td>
			</tr>
		</table>
		<table style="margin-top:10px; width: 100%;font-size:10pt " border='0'  cellpadding="0" cellspacing="0">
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
		<table style="margin-top:10px; width: 100%;font-size:12pt " border='0'  cellpadding="0" cellspacing="0">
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
		<table style="margin-top:10px; width: 100%;font-size:12pt " border='0'  cellpadding="0" cellspacing="0">	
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
		<table style="margin-top:10px; width: 100%;font-size:11pt " border='0'  cellpadding="0" cellspacing="0">	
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
</div>
