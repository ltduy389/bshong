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

	function doingaydb($ngaydb){
			 $arry1 = explode('/',$ngaydb);
			 return $arry1[2]."-".$arry1[1]."-".$arry1[0];
	} 


	if(isset($_POST["_ngaytu"])) $ngaytu = doingaydb($_POST["_ngaytu"]); else $ngaytu = date('Y-m-d');
	if(isset($_POST["_ngayden"])) $ngayden = doingaydb($_POST["_ngayden"]); else $ngayden = date('Y-m-d');

	
	$pk_benhnhan = new baocaothongke();
	$pk_benhnhan->Set_ngaytu($ngaytu);
	$pk_benhnhan->Set_ngayden($ngayden);
	$data_benhnhan = $pk_benhnhan->Baocaokhambenh_demsoluong();
	$ndata = $data_benhnhan == false ? 0:$data_benhnhan[0]['sl'];
?>
<div style='width:100%;color:blue;font-size:15pt;'><b>Tổng số: <?php echo $ndata ?></b></div>
<table class='tb_danhsach' style="width:100%;font-size:9pt" border="1"  cellpadding="0" >
		<tr style='background-color:#41c0f2'>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">STT</td>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">IDBN</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:15%">Họ Tên</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:3%">Năm sinh</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:20%">Địa chỉ</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:10%">Số ĐT</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:15%">Ngày Khám</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;width:42%">Chẩn đoán</td>
		</tr>
		<?php 
		if($ndata >0){
		/* Lấy danh sách phân trang */
		$Page = $_POST['_page'];
		$Limit = 20;
		$Start = $Limit * ($Page - 1);
		$NumPage = 4;
		$pk_benhnhan->Set_num($Limit);
		$pk_benhnhan->Set_start($Start);
		$data_khambenh = $pk_benhnhan->Baocaokhambenh_phantrang();
		$n_data_dmdiachi_phantrang = $data_khambenh == false ? 0 : count($data_khambenh);			
			for($i=0;$i<$n_data_dmdiachi_phantrang;$i++){ 
			if(isset($data_khambenh[$i]['id'])) $stt = $i+1; else $stt = '&nbsp';
			if(isset($data_khambenh[$i]['id'])) $id = $data_khambenh[$i]['id']; else $id = '&nbsp';
			if(isset($data_khambenh[$i]['hotenbn'])) $hotenbn = $data_khambenh[$i]['hotenbn']; else $hotenbn = '&nbsp';
			if(isset($data_khambenh[$i]['ngaysinh'])) $ngaysinh = $data_khambenh[$i]['ngaysinh']; else $ngaysinh = '&nbsp';
			if(isset($data_khambenh[$i]['diachi'])) $diachi = $data_khambenh[$i]['diachi']; else $diachi = '&nbsp';
			if(isset($data_khambenh[$i]['sodienthoai'])) $sodienthoai = $data_khambenh[$i]['sodienthoai']; else $sodienthoai = '&nbsp';
			if(isset($data_khambenh[$i]['chandoan'])) $chandoan = $data_khambenh[$i]['chandoan']; else $chandoan = '&nbsp';
			if(isset($data_khambenh[$i]['ngaykham']) && $data_khambenh[$i]['ngaykham'] != '') {
				$mahsgannhat = $data_khambenh[$i]['ngaykham']; 
				$ngaykhamgannhat = doingaybang4($data_khambenh[$i]['ngaykhamgannhat']);
			} else {$mahsgannhat = '';$ngaykhamgannhat ='';$img_inlaidon='';$xulyindon='';}
		
		?>
		<tr class="tb_danhsach_tr" >
			<td  style="text-align:center;"><?php echo ($Start + $i + 1); ?></td>
			<td  style="text-align:center;"><?php echo $id ?></td>
			<td  ><?php echo $hotenbn ?></td>
			<td  ><?php echo $ngaysinh ?></td>
			<td  ><?php echo $diachi ?></td>
			<td  ><?php echo $sodienthoai ?></td>
			<td  style="text-align:center;" ><?php echo $ngaykhamgannhat ?></td>
			<td  ><?php echo $chandoan ?></td>
		</tr>
		<?php }
		}else{ ?>
		<tr>
			<td colspan='8'>Không có dữ liệu</td>
		</tr>
		<?php } ?>
</table>	
<?php
if($ndata != 0)
	PhanTrang($Page, $ndata, $Limit, 4);
?>