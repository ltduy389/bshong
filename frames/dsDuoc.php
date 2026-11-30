<link rel="stylesheet" type="text/css" href="../css/style.css"/>
<?php
/**
 * File được tạo bởi Võ Văn Tây - DEV
 * Email: vvantay.leopard@gmail.com
 * Công ty Cổ phần LeoPard
 * Website: leopardjsc.com
 * Date created: 10/19/2019 11:07:15 PM
 */

spl_autoload_register(function ($TenLop) {
	$file = '../classes/' . $TenLop . '.php';
	if (is_readable($file)) {
		require_once($file);
	} else
		trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
});
require_once('../function.php');
/* Khai báo class */
$oj_dmduoc = new dmthuoc();
if (isset($_POST["_tenthuoc"])) $tenthuoc = $_POST["_tenthuoc"]; else $tenthuoc = "";
if (isset($_POST["_tengoc"])) $tengoc = $_POST["_tengoc"]; else $tengoc = "";


/* Set dữ liệu */

if (trim($tenthuoc) != '') $oj_dmduoc->Set_tenthuoc($tenthuoc);
if (trim($tengoc) != '') $oj_dmduoc->Set_tengoc($tengoc);
$data_dmdiachi = $oj_dmduoc->LayDanhSach_Danhmuc();
$n_data_dmdiachi = $data_dmdiachi == false ? 0 : count($data_dmdiachi);
?>
<table class='tb_danhsach' style="width:100%" border="1" cellpadding="0">
    <tr style='background-color:#41c0f2'>
        <td style="vertical-align:middle;text-align:center;width:5%">STT</td>
        <td style="vertical-align:middle;text-align:center;">Tên thuốc</td>
        <td style="vertical-align:middle;text-align:center;width:5%">ĐVT</td>
        <td style="vertical-align:middle;text-align:center;width:5%">Đơn giá</td>
        <td style='width:5%'></td>
    </tr>
	<?php
	if ($n_data_dmdiachi != 0) {

		/* Lấy danh sách phân trang */
		$Page = $_POST['_page'];
		$Limit = 15;
		$Start = $Limit * ($Page - 1);
		$NumPage = 4;
		$oj_dmduoc->Set_num($Limit);
		$oj_dmduoc->Set_start($Start);
		$data_thuoc = $oj_dmduoc->LayDanhSach_DanhmucPhanTrang();
		$n_data_dmdiachi_phantrang = $data_thuoc == false ? 0 : count($data_thuoc);
		for ($i = 0; $i < $n_data_dmdiachi_phantrang; $i++) {

			$tenthuoc_show = $data_thuoc[$i]['tenthuoc'] . ' (' . $data_thuoc[$i]['tengoc'] . ' ' . $data_thuoc[$i]['hamluong'] . ' ) ';
			$tengoc2 = $data_thuoc[$i]['tengoc'];
			$tenthuoc = $data_thuoc[$i]['tenthuoc'];
			$mathuoc = $data_thuoc[$i]['mathuoc'];
			$donvi = $data_thuoc[$i]['donvi'];
			$dongia = $data_thuoc[$i]['dongia'];
			$xuly = "fr_dmduoc_XemChiTiet('" . $mathuoc . "')";
			?>
            <tr>
                <td style='text-align: center; cursor: pointer;' onclick="<?php echo $xuly ?>">
                    <label><?php echo($Start + $i + 1); ?></label></td>
                <td style='text-align: center; cursor: pointer;text-align:left' onclick="<?php echo $xuly ?>">
                    <label><?php echo $tenthuoc_show; ?></label></td>
                <td style='text-align: center; cursor: pointer;text-align:center' onclick="<?php echo $xuly ?>">
                    <label><?php echo $donvi; ?></label></td>
                <td style='text-align: center; cursor: pointer;text-align:center' onclick="<?php echo $xuly ?>">
                    <label><?php echo number_format($dongia); ?></label></td>
                <td style='text-align: center; cursor: pointer;vertical-align:middle;'><img
                            onclick="XoaDuoc('<?php echo $mathuoc ?>','<?php echo $tenthuoc_show ?>')"
                            style='vertical-align:middle;width:16px;cursor:pointer;'
                            src='./images/iconfinder_trash_100982.png'></td>
            </tr>
			<?php
		}
	} else echo '<tr><td colspan="5" align="center"><label>Danh sách rỗng</label></td></tr>';
	?>
</table>
<?php
if ($n_data_dmdiachi != 0)
	PhanTrang($Page, $n_data_dmdiachi, $Limit, 4);
?>
