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

	
	$pk_benhnhan = new nguoidung();
	$data_benhnhan = $pk_benhnhan->nguoidungdanhsach();
	$ndata = $data_benhnhan == false ? 0:count($data_benhnhan);
?>
<div style='width:100%;color:blue;font-size:15pt;'><b>Tổng số: <?php echo $ndata ?></b></div>
<table class='tb_danhsach' style="width:100%;font-size:9pt" border="1"  cellpadding="0" >
		<tr style='background-color:#41c0f2'>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">STT</td>
			<td style="vertical-align:middle;text-align:center;width:35%;font-size:12pt">User</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt;">Họ Tên</td>

		</tr>
		<?php 
		if($ndata >0){
		
			for($i=0;$i<$ndata;$i++){ 
			if(isset($data_benhnhan[$i]['id'])) $stt = $i+1; else $stt = '&nbsp';
			if(isset($data_benhnhan[$i]['id'])) $id = $data_benhnhan[$i]['id']; else $id = '&nbsp';
			if(isset($data_benhnhan[$i]['manguoidung'])) $hotenbn = $data_benhnhan[$i]['manguoidung']; else $hotenbn = '&nbsp';
			if(isset($data_benhnhan[$i]['tennguoidung'])) $tennguoidung = $data_benhnhan[$i]['tennguoidung']; else $tennguoidung = '&nbsp';
			
		
		?>
		<tr class="tb_danhsach_tr" >
			<td  style="text-align:center;"><?php echo ($i + 1); ?></td>
			<td  ><?php echo $hotenbn ?></td>
			<td  ><?php echo $tennguoidung ?></td>

		</tr>
		<?php }
		}else{ ?>
		<tr>
			<td colspan='4'>Không có dữ liệu</td>
		</tr>
		<?php } ?>
</table>	
