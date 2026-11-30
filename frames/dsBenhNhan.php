<?php
	ob_start();
	session_start();

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
    require_once('../function.php');
	function doingaybang4($ngaydb){
		if($ngaydb != '' && $ngaydb != '0000-00-00 00:00:00'){
			 $arry1 = explode(' ',$ngaydb);
			 $arry2 =  explode('-',$arry1[0]);  
			 $arry3 =  explode(':',$arry1[1]);  
			 return $arry2[2]."/".$arry2[1]."/".$arry2[0].' '.$arry3[0].':'.$arry3[1];
		}else return '';
	} 

	if(isset($_POST["_id"])) $id = $_POST["_id"]; else $id = "";
	if(isset($_POST["_sodienthoai"])) $sodienthoai = $_POST["_sodienthoai"]; else $sodienthoai = "";
	if(isset($_POST["_hotenbn"])) $hotenbn = $_POST["_hotenbn"]; else $hotenbn = "";
	if(isset($_POST["_diachi"])) $diachi = $_POST["_diachi"]; else $diachi = "";
	if(isset($_POST["_gioitinh"])) $gioitinh = $_POST["_gioitinh"]; else $gioitinh = "";
	if(isset($_POST["_ngaysinh"])) $ngaysinh = $_POST["_ngaysinh"]; else $ngaysinh = "";
	if(isset($_POST["_cccd"])) $cccd = $_POST["_cccd"]; else $cccd = "";
	
	$pk_benhnhan = new benhnhan();
	if($id != '') $pk_benhnhan->Set_id($id);
	if($sodienthoai != '') $pk_benhnhan->Set_sodienthoai($sodienthoai);
	if($hotenbn != '') $pk_benhnhan->Set_hotenbn($hotenbn);
	if($diachi != '') $pk_benhnhan->Set_diachi($diachi);
	if($gioitinh != '') $pk_benhnhan->Set_gioitinh($gioitinh);
	if($ngaysinh != '') $pk_benhnhan->Set_ngaysinh($ngaysinh);
	if($cccd != '') $pk_benhnhan->Set_cccd($cccd);
	$data_benhnhan = $pk_benhnhan->LayDanhSach_Timkiem();
	$ndata = $data_benhnhan == false ? 0:count($data_benhnhan);
	$max_ndata = $ndata > 20 ? $ndata:20;
	if($max_ndata>20) $max_ndata=20;
	//echo $max_ndata;
?>
<table class='tb_danhsach' style="width:100%" border="1"  cellpadding="0" >
		<tr style='background-color:#41c0f2'>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">STT</td>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">IDBN</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:20%">Họ Tên</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:5%">Năm sinh</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:30%">Địa chỉ</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:10%">Số ĐT</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:10%">CCCD</td>
			<td  colspan='2' style="vertical-align:middle;text-align:center;font-size:12pt;width:15%">Ngày Khám gần nhất</td>
			<td style='width:10%' colspan='2'></td>
		</tr>
		<?php 
			for($i=0;$i<$max_ndata;$i++){ 
			if(isset($data_benhnhan[$i]['id'])) $stt = $i+1; else $stt = '&nbsp';
			if(isset($data_benhnhan[$i]['id'])) $id = $data_benhnhan[$i]['id']; else $id = '&nbsp';
			if(isset($data_benhnhan[$i]['hotenbn'])) $hotenbn = $data_benhnhan[$i]['hotenbn']; else $hotenbn = '&nbsp';
			if(isset($data_benhnhan[$i]['ngaysinh'])) $ngaysinh = $data_benhnhan[$i]['ngaysinh']; else $ngaysinh = '&nbsp';
			if(isset($data_benhnhan[$i]['diachi'])) $diachi = $data_benhnhan[$i]['diachi']; else $diachi = '&nbsp';
			if(isset($data_benhnhan[$i]['sodienthoai'])) $sodienthoai = $data_benhnhan[$i]['sodienthoai']; else $sodienthoai = '&nbsp';
			if(isset($data_benhnhan[$i]['cccd'])) $cccd = $data_benhnhan[$i]['cccd']; else $cccd = '&nbsp';
			if(isset($data_benhnhan[$i]['mahsgannhat']) && $data_benhnhan[$i]['mahsgannhat'] != '') {
				$mahsgannhat = $data_benhnhan[$i]['mahsgannhat']; 
				$ngaykhamgannhat = doingaybang4($data_benhnhan[$i]['ngaykhamgannhat']);
				$img_inlaidon = "<img title='IN LẠI ĐƠN'  style='vertical-align:middle' src='./images/printer.png' >";
				$xulyindon = "window.open('./frames/In_donthuoc.php?mahs=".$mahsgannhat."','mywindow','width=800,height=800');";
			} else {$mahsgannhat = '';$ngaykhamgannhat ='';$img_inlaidon='';$xulyindon='';}
			
			if(isset($data_benhnhan[$i]['id'])) $xuly = 'LayChiTietBenhNhan("'.$id.'")'; else $xuly = 'jAlert("Vui lòng chọn vào tên bệnh nhân cần khám !")';
			
		?>
		<tr class="tb_danhsach_tr" >
			<td onclick='<?php echo $xuly ?>' style="text-align:center;"><?php echo $stt ?></td>
			<td onclick='<?php echo $xuly ?>' style="text-align:center;"><?php echo $id ?></td>
			<td onclick='<?php echo $xuly ?>' ><?php echo $hotenbn ?></td>
			<td onclick='<?php echo $xuly ?>' ><?php echo $ngaysinh ?></td>
			<td onclick='<?php echo $xuly ?>' ><?php echo $diachi ?></td>
			<td onclick='<?php echo $xuly ?>' ><?php echo $sodienthoai ?></td>
			<td onclick='<?php echo $xuly ?>' ><?php echo $cccd ?></td>
			<td onclick="<?php echo $xulyindon ?>"  style="text-align:center;vertical-align:middle" ><?php echo $img_inlaidon ?></td>
			<td onclick="<?php echo $xulyindon ?>"  style="text-align:center;" ><?php echo $ngaykhamgannhat ?></td>
			<?php if(isset($data_benhnhan[$i]['id'])){ ?>
			<td style='text-align:center;vertical-align:middle'><img title='Chỉnh sửa bệnh nhân' Onclick="XemChiTiet_BenhNhan('<?php echo $id ?>')" style='vertical-align:middle' src='./images/iconfinder_compose_1055085.png' ></td>
			<td style='text-align:center;vertical-align:middle'><img title='Xóa bệnh nhân' Onclick="Xoa_BenhNhan('<?php echo $id ?>','<?php echo $hotenbn ?>')" style='vertical-align:middle' src='./images/iconfinder_user-red-delete3_44056.png' ></td>
			<?php }else{ ?>
			<td ></td>			
			<td ></td>			
			<?php } ?>
		</tr>
		<?php } ?>
</table>	