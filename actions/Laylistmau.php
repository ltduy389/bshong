<?php
	/**
	 * File được tạo bởi Võ Văn Tây - DEV
	 * Email: vvantay.leopard@gmail.com
	 * Công ty Cổ phần LeoPard
	 * Website: leopardjsc.com
	 * Date created: 10/23/2019 9:56:31 PM
	 */ 

	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");

	$sql = ' SELECT * FROM pk_phieukhamphusan_mau WHERE 1';

	if(isset($_POST['_tenmau'])){
		$sql .= " AND tenmau like '%".$_POST['_tenmau']."%'";
	}
	$service = new dataservice();
	$data = $service->ExecuteQuery($sql);
?>
<table class='tb_danhsach' style="width:100%" border="1"  cellpadding="0" >
		<tr style='background-color:#41c0f2'>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">STT</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt">Tên mẫu</td>
			<td style='width:10%' ></td>
		</tr>
		<?php for($i=0;$i<count($data);$i++){ ?>
		<tr class="tb_danhsach_tr" >
			<td style="text-align:center;"><?php echo ($i+1) ?></td>
			<td ><?php echo $data[$i]['tenmau'] ?></td>
			<td style='text-align:center;'   ><img onclick="fr_formmau_Xoa('<?php echo $data[$i]['mahs'] ?>','<?php echo $data[$i]['tenmau'] ?>')"  style='vertical-align:middle;width:16px;cursor:pointer;' src='./images/iconfinder_trash_100982.png' > </td>
		</tr>
		<?php } ?>
</table>
