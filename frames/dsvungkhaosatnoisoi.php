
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

	if(isset($_POST["_tenvks"])) $tenvks = $_POST["_tenvks"]; else $tenvks = "";

	
	$pk_vks = new pk_vungkhaosatnoisoi();	
	$data_vks = $pk_vks->LayDanhSach('', $tenvks, '');
	$ndata = $data_vks == false ? 0:count($data_vks);
	$max_ndata =  $ndata;
	//echo $max_ndata;
?>
<table class='tb_danhsach' style="width:100%" border="1"  cellpadding="0" >
		<tr style='background-color:#41c0f2'>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">STT</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt">Tên vks</td>
			<td style='width:10%' ></td>
		</tr>
		<?php 
			for($i=0;$i<$max_ndata;$i++){ 
			if(isset($data_vks[$i]['id'])) $stt = $i+1; else $stt = '&nbsp';
			if(isset($data_vks[$i]['id'])) $id = $data_vks[$i]['id']; else $id = '&nbsp';
			if(isset($data_vks[$i]['tenvks'])) $tenvks = $data_vks[$i]['tenvks']; else $tenvks = '&nbsp';
			if(isset($data_vks[$i]['mavks'])) $mavks = $data_vks[$i]['mavks']; else $mavks = '';	
		?>
		<tr class="tb_danhsach_tr" >
			<td onclick="fr_vungkhaosatnoisoi_taovungmoi('<?php echo $mavks ?>')" style="text-align:center;"><?php echo $stt ?></td>
			<td onclick="fr_vungkhaosatnoisoi_taovungmoi('<?php echo $mavks ?>')" ><?php echo $tenvks ?></td>
			<td style='text-align:center;'   ><?php if(isset($data_vks[$i]['mavks'])) { ?><img onclick="fr_vungkhaosatnoisoi_Xoa('<?php echo $mavks ?>','<?php echo $tenvks ?>')"  style='vertical-align:middle;width:16px;cursor:pointer;' src='./images/iconfinder_trash_100982.png' > <?php } ?></td>
		</tr>
		<?php } ?>
</table>	