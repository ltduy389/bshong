<?php
// Nhánh nam khoa của action lưu/đọc phiếu khám và phiếu mẫu.
if (!isset($namkhoaAction)) { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
if (!isset($_SESSION)) session_start();
header('Content-Type: application/json; charset=utf-8');
try {
    if (!pk_namkhoa::dangNhap()) throw new RuntimeException('AUTH');
    $mahs = isset($_POST['_mahs']) ? $_POST['_mahs'] : '';
    $service = new pk_namkhoa();
    if ($namkhoaAction === 'save') {
        $service->luu($mahs, $_POST, $_SESSION['manguoidung_pkdk']);
        echo json_encode(array('ok'=>true, 'mahs'=>$mahs, 'loai'=>pk_namkhoa::LOAI));
    } elseif ($namkhoaAction === 'template_save') {
        $maMau = $service->luuMau($_POST);
        echo json_encode(array('ok'=>true, 'mahs'=>$maMau, 'loai'=>pk_namkhoa::LOAI));
    } elseif ($namkhoaAction === 'template_read') {
        echo json_encode(array('ok'=>true, 'data'=>$service->layMau($mahs, pk_namkhoa::LOAI)));
    } else {
        $state = $service->trangThai($mahs);
        if ($state['phieu_mahs'] !== null && $state['loai'] !== pk_namkhoa::LOAI) throw new RuntimeException('CONFLICT');
        $data = $state['loai'] === pk_namkhoa::LOAI ? $service->chiTiet($mahs) : null;
        echo json_encode(array('ok'=>true, 'data'=>$data));
    }
} catch (Exception $e) {
    $code = $e instanceof PDOException ? 'ERROR' : $e->getMessage();
    echo json_encode(array('ok'=>false, 'code'=>$code, 'message'=>pk_namkhoa::thongBao($code)));
}
exit;
