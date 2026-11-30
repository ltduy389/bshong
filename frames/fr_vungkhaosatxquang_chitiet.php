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
		$arry1 = explode(' ',$ngaydb);
	 $arry2 =  explode('-',$arry1[0]);  
	 $arry3 =  explode(':',$arry1[1]);  
	 return $arry2[0].$arry2[1].$arry2[2].$arry3[0].$arry3[1];
	} 
	if(isset($_POST["_mavks"])) $mavks = $_POST["_mavks"]; else $mavks = "";
	
	$cl_vks = new pk_vungkhaosatxquang();
	if($mavks != '') $data = $cl_vks->LayDanhSach($mavks, '', '');
	else {
		$data[0]['tenvks'] = '';
		$data[0]['motavks'] = '';
		$data[0]['ketluan'] = '';
	}
?>
<script>
	//Lấy danh sách Đơn Thuốc//
	function fr_vungkhaosatxquang_quaylai(){
		$.ajax({
			type: "POST",
			url: "./frames/fr_vungkhaosatxquang.php",
			success : function(result){ $('#show_danhmuc').html(result); },
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	//Lấy danh sách Đơn Thuốc//
	//Lấy danh sách Đơn Thuốc//
	function fr_luuvungkhaosatxquang(){		
		$.ajax({
			type: "POST",
			url: "./actions/vungkhaosatxquang_xuly.php",
			data:{
				_mavks:$('#mavks').val(),
				_tenvks:$('#tenvks').val(),
				_motavks:CKEDITOR.instances['KetQuaVSK'].getData(),
				_ketluan:$('#ketluan').val()

			},
			success : function(result){ 
				if(result != 'ERROR_ADD' && result != 'ERROR') {
					jAlert('Thêm mới thành công !');
					fr_vungkhaosatxquang_quaylai();
				}
			},
			error: function(jqXHR, exception) { errorInfo(jqXHR, exception); }
		});
	}

	
	$(function()
	{
		CKEDITOR.replace('KetQuaVSK',{height:'400px'},{autoGrow_minHeight:300});
		
	})
</script>
<input type='text' id='mavks'  value ='<?php echo $mavks ?>' />
<table style='width:100%;' border='0'>
	<tr>
		<td>Tên VKS:</td>
		<td  style='width:400px'><input type='text' id='tenvks' style='width:100%' value="<?php echo $data[0]['tenvks'] ?>" /></td>
	</tr>
	<tr>
		<td colspan='2' style='width:100%'>Vùng mô tả</td>
	</tr>
	<tr>
		<td colspan='2' style='width:100%'><textarea id='KetQuaVSK' style='width:100%;min-height:120px'><?php echo $data[0]['motavks'] ?></textarea></td>
	</tr>
	<tr style='display:none'>
		<td colspan='2' style='width:100%'>Kết luận</td>
	</tr>
	<tr  style='display:none'>
		<td colspan='2' style='width:100%'><textarea id='ketluan' style='width:100%;min-height:120px'><?php echo $data[0]['ketluan'] ?></textarea></td>
	</tr>
	<tr>
		<td colspan='2'>
			<table  border='0' style='width:100%; border-spacing: 5px;border-collapse: separate;'>
				<td></td>
				<td></td>
				<td style='width:15%'><button  style='width:100%;' class='btAction' onclick='fr_luuvungkhaosatxquang()'  ><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
				<td style='width:25%'><button  style='width:100%;' class='btTimkiem' onclick='fr_vungkhaosatxquang_quaylai()' id='btQuayLai' ><img  style='vertical-align:middle' src='./images/iconfinder_42_62699.png' > Quay lại </button></td>
			</table>		
		</td>
	</tr>
</table>