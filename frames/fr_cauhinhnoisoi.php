<?php
	spl_autoload_register(function ($TenLop) {
		$file = '../classes/' . $TenLop. '.php';
		if (is_readable($file)){
			require_once($file);
		}else
			trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
	});
	include("../function.php");
	$sql = ' SELECT * FROM pk_cauinhnoisoi WHERE 1';
	$service = new dataservice();
	$data = $service->ExecuteQuery($sql);
	$phangiai = $data[0]['phangiai'];

?>

<table>
	<tr>
		<td>Độ phân giải:</td>
		<td>
			<select id='cauhinhnoisoi' style='width:100%;vertical-align:top;float:right' >
				<option value='320x240' <?php if($phangiai=='320x240') echo "selected"; ?> >QVGA (320x240)</option>
				<option value='640x480' <?php if($phangiai=='640x480') echo "selected"; ?> >VGA (640x480)</option>
				<option value='1280x720' <?php if($phangiai=='1280x720') echo "selected"; ?> >HD (1280x720)</option>
				<option value='1920x1080' <?php if($phangiai=='1920x1080') echo "selected"; ?> >fullHD (1920x1080)</option>
				<option value='4096x2160' <?php if($phangiai=='4096x2160') echo "selected"; ?> >4K (4096x2160)</option>
				<option value='7680x4320' <?php if($phangiai=='7680x4320') echo "selected"; ?> >8K (7680x4320)</option>
			</select>
		</td>
	</tr>
	<tr><td colspan='2' style='height:20px'></td></tr>
	<tr>
		<td colspan='2'><button style='width:100%;' onclick='capnhatcauhinhnoisoi()' class='btAction'><img  style='vertical-align:middle' src='./images/iconfinder_save_101253.png' > Lưu </button></td>
	</tr>
</table>