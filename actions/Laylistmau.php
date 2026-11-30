<?php
if (!isset($_SESSION)) session_start();
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
header('Content-Type: text/html; charset=utf-8');
try {
    if (!pk_namkhoa::dangNhap()) { http_response_code(403); echo 'Vui lòng đăng nhập lại.'; exit; }
    $service = new pk_namkhoa();
    $loai = isset($_POST['_loai']) ? $_POST['_loai'] : '';
    $search = isset($_POST['_tenmau']) ? $_POST['_tenmau'] : '';
    $data = $service->danhSachMau($loai, $search);
} catch (Exception $e) {
    http_response_code(500); echo 'Không thể tải danh sách mẫu.'; exit;
}
?>
<table class='tb_danhsach' style="width:100%" border="1"  cellpadding="0" >
		<tr style='background-color:#41c0f2'>
			<td style="vertical-align:middle;text-align:center;width:5%;font-size:12pt">STT</td>
			<td style="vertical-align:middle;text-align:center;font-size:12pt">Tên mẫu</td>
			<td style='width:10%' ></td>
		</tr>
		<?php for($i=0;$i<count($data);$i++){
            $onclick = 'fr_formmau_Xoa(' . json_encode($data[$i]['mahs']) . ',' . json_encode($data[$i]['tenmau']) . ')';
        ?>
		<tr class="tb_danhsach_tr" >
			<td style="text-align:center;"><?php echo ($i+1) ?></td>
			<td ><?php echo htmlspecialchars($data[$i]['tenmau'], ENT_QUOTES, 'UTF-8'); ?></td>
			<td style='text-align:center;'><img onclick="<?php echo htmlspecialchars($onclick, ENT_QUOTES, 'UTF-8'); ?>" style='vertical-align:middle;width:16px;cursor:pointer;' src='./images/iconfinder_trash_100982.png' alt="Xóa mẫu"></td>
		</tr>
		<?php } ?>
</table>
