<link rel="stylesheet" type="text/css" href="../css/style.css"/>
<?php
/**
 * File được tạo bởi Đoàn Thanh Vũ - DEV
 * Email: dtvu.leopardsolutions@gmail.com
 * Công ty Cổ phần LeoPard
 * Website: leopardjsc.com
 * Date created: 22/06/2024 10:21:00 PM
 */

spl_autoload_register(function ($TenLop) {
	$file = '../classes/' . $TenLop . '.php';
	if (is_readable($file)) {
		require_once($file);
	} else
		trigger_error("The class '" . $TenLop . "' or the file '" . $TenLop . "' failed to spl_autoload ");
});
require_once('../function.php');
require_once '../classes/qvDataLaravels.php';

if (isset($_POST["_tendichvu"])) $tendichvu = $_POST["_tendichvu"]; else $tendichvu = null;

$query = pkDmdichvu::query();
if ($tendichvu) {
	$n_data_dmdiachi = pkDmdichvu::where('tendichvu', 'like', "%$tendichvu%")->count();
} else {
	$n_data_dmdiachi = $query->count();
}

?>
<table class='tb_danhsach' style="width:100%;" border="1" cellpadding="0">
    <tr style='background-color:#41c0f2; color: #fff'>
        <td style="vertical-align:middle;text-align:center;width:5%; padding: 3px">STT</td>
        <td style="vertical-align:middle;text-align:center; padding: 3px">Tên dịch vụ</td>
        <td style="vertical-align:middle;text-align:center;width:5%; padding: 3px">ĐVT</td>
        <td style="vertical-align:middle;text-align:center;width:15%; padding: 3px">Đơn giá</td>
        <td style='width:5%;text-align:center;'>#</td>
    </tr>
	<?php
	if ($n_data_dmdiachi != 0) {

		/* Lấy danh sách phân trang */
		$Page = $_POST['_page'];
		$Limit = 15;
		$Start = $Limit * ($Page - 1);
		$NumPage = 4;
		$dsdata = pkDmdichvu::skip($Start)->take($Limit)->get();

		foreach ($dsdata as $key => $data):
			$xuly = "xem_chi_tiet('$data->id')";
			?>
            <tr>
                <td style='text-align: center; cursor: pointer;' onclick="<?= $xuly ?>">
                    <label><?= ($Start + $key + 1); ?></label></td>
                <td style='text-align: center; cursor: pointer;text-align:left' onclick="<?= $xuly ?>">
                    <label><?= $data->tendichvu; ?></label></td>
                <td style='text-align: center; cursor: pointer;text-align:center' onclick="<?= $xuly ?>">
                    <label><?= $data->dvt; ?></label></td>
                <td style='text-align: center; cursor: pointer;text-align:center' onclick="<?= $xuly ?>">
                    <label><?= number_format($data->dongia); ?></label></td>
                <td style='text-align: center; cursor: pointer;vertical-align:middle;'><img
                            onclick="xoa_data('<?= $data->id ?>','<?= $data->tendichvu ?>')"
                            style='vertical-align:middle;width:16px;cursor:pointer;'
                            src='./images/iconfinder_trash_100982.png'></td>
            </tr>
		<?php
		endforeach;
	} else echo '<tr><td colspan="5" align="center"><label>Danh sách rỗng</label></td></tr>';
	?>
</table>
<?php
if ($n_data_dmdiachi != 0)
	PhanTrang($Page, $n_data_dmdiachi, $Limit, 4);
?>
