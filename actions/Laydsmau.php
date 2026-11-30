<?php
if (!isset($_SESSION)) session_start();
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
header('Content-Type: text/html; charset=utf-8');
echo '<option value="">Chọn mẫu</option>';
try {
    if (!pk_namkhoa::dangNhap()) { http_response_code(403); exit; }
    $service = new pk_namkhoa();
    $loai = isset($_POST['_loai']) ? $_POST['_loai'] : '';
    foreach ($service->danhSachMau($loai) as $row) {
        echo '<option value="' . htmlspecialchars($row['mahs'], ENT_QUOTES, 'UTF-8') . '">' .
            htmlspecialchars($row['tenmau'], ENT_QUOTES, 'UTF-8') . '</option>';
    }
} catch (Exception $e) {
    http_response_code(500);
}
