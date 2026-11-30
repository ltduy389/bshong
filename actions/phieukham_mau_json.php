<?php
if (isset($_POST['_loai']) && $_POST['_loai'] === 'khamnamkhoa') {
    $namkhoaAction = 'template_read';
    require __DIR__ . '/phieukham_namkhoa.php';
}
if (!isset($_SESSION)) session_start();
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
header('Content-Type: application/json; charset=utf-8');
try {
    if (!pk_namkhoa::dangNhap()) { echo '[]'; exit; }
    $mahs = isset($_POST['_mahs']) ? $_POST['_mahs'] : '';
    $loai = isset($_POST['_loai']) ? $_POST['_loai'] : '';
    $service = new pk_namkhoa();
    echo json_encode($service->layMau($mahs, $loai));
} catch (Exception $e) {
    echo '[]';
}
