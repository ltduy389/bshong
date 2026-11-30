<?php
ob_start();
session_start();

spl_autoload_register(function ($TenLop) {
	$file = '../classes/' . $TenLop . '.php';
	if (is_readable($file)) {
		require_once($file);
	} else
		trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
});
require_once('../function.php');
function doingaybang4($ngaydb)
{
	$arry1 = explode(' ', $ngaydb);
	$arry2 = explode('-', $arry1[0]);
	$arry3 = explode(':', $arry1[1]);
	return $arry2[0] . $arry2[1] . $arry2[2] . $arry3[0] . $arry3[1];
}

if (isset($_POST["_mahs"])) $mahs = $_POST["_mahs"]; else $mahs = "";


$pk_benhnhan = new donthuoc();
if ($mahs != '') $pk_benhnhan->Set_mahs($mahs);
$data_donthuoc = $pk_benhnhan->LayDanhSachKeDon();
$ndata = $data_donthuoc == false ? 0 : count($data_donthuoc);
$max_ndata = $ndata > 10 ? $ndata : 10;
//echo $max_ndata;
$t_tongtien=0;
for ($i = 0; $i < $max_ndata; $i++) {
	if (isset($data_donthuoc[$i]['mahs'])) {
		$mahs = $data_donthuoc[$i]['mahs'];
		$stt = $i + 1;
	} else {
		$mahs = '';
		$stt = "";
	}
	if (isset($data_donthuoc[$i]['madt'])) {
		$madt = $data_donthuoc[$i]['madt'];
	} else {
		$madt = '';
	}
	if (isset($data_donthuoc[$i]['mathuoc'])) $mathuoc = $data_donthuoc[$i]['mathuoc']; else $mathuoc = '';
	if (isset($data_donthuoc[$i]['tenthuoc'])) $tenthuoc = $data_donthuoc[$i]['tenthuoc']; else $tenthuoc = '';
	if (isset($data_donthuoc[$i]['donvi'])) $donvi = $data_donthuoc[$i]['donvi']; else $donvi = '';
	if (isset($data_donthuoc[$i]['cachdung'])) $cachdung = $data_donthuoc[$i]['cachdung']; else $cachdung = '';
	if (isset($data_donthuoc[$i]['soluong'])) $soluong = $data_donthuoc[$i]['soluong']; else $soluong = '';
	if (isset($data_donthuoc[$i]['dongia'])) $dongia = $data_donthuoc[$i]['dongia']; else $dongia = 0;
	if ($soluong && $dongia) $tongtien = $soluong * $dongia; else $tongtien = 0;
	$t_tongtien = $t_tongtien + $tongtien;

	?>
    <tr class='tb_danhsach_tr'>
        <td style="vertical-align:middle;text-align:center;width:3%;px"><?php echo $stt ?></td>
        <td style="vertical-align:middle;width:30%;padding-left:5px"><?php echo $tenthuoc ?></td>
        <td style="vertical-align:middle;text-align:center;;width:10%"><?php echo $donvi ?></td>
        <td style="vertical-align:middle;padding-left:20px"><?php echo $cachdung ?></td>
        <td style="vertical-align:middle;text-align:center;;width:8%"><?php echo $soluong ?></td>
        <td style="vertical-align:middle;text-align:center;;width:8%"><?php echo $dongia > 0 ? number_format($dongia) : '' ?></td>
        <td style="vertical-align:middle;text-align:center;;width:8%"><?php echo $tongtien > 0 ? number_format($tongtien) : '' ?></td>
        <td style="vertical-align:middle;text-align:center;width:3%">
			<?php if (isset($data_donthuoc[$i]['mahs'])) { ?><img
                onclick="XoaThuocTrongDonThuoc('<?php echo $madt ?>','<?php echo $tenthuoc ?>','<?php echo $mahs ?>')"
                style='vertical-align:middle;width:16px;cursor:pointer;'
                src='./images/iconfinder_trash_100982.png' > <?php } ?>
        </td>
    </tr>
<?php } ?>	
<tr><td colspan='8' style='vertical-align:middle;text-align:center;display:none' ><input type='text' id='t_tienthuoc' value='<?php echo $t_tongtien ?>' ></td></td>
	