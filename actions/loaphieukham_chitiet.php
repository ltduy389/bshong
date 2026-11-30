<?php
if (isset($_POST['_loai']) && $_POST['_loai'] === 'khamnamkhoa') {
    $namkhoaAction = 'read';
    require __DIR__ . '/phieukham_namkhoa.php';
}
if (!isset($_SESSION)) session_start();
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
header('Content-Type: application/json; charset=utf-8');
function doingay($value)
{
    if (!$value || substr($value, 0, 10) === '0000-00-00') return '';
    return substr($value, 8, 2) . '/' . substr($value, 5, 2) . '/' . substr($value, 0, 4);
}
try {
    if (!pk_namkhoa::dangNhap()) { echo '[]'; exit; }
    $mahs = isset($_POST['_mahs']) ? $_POST['_mahs'] : '';
    $service = new pk_namkhoa();
    $data = $service->chiTiet($mahs);
    if (!$data) { echo '[]'; exit; }
    unset($data['id']);
    if ($data['loai'] === pk_namkhoa::LOAI) $data['benhsu'] = $data['benhsu_namkhoa'];
    $data['ngaykham'] = doingay($data['ngaykham']);
    $data['ngaytaikham'] = doingay($data['ngaytaikham']);
    echo json_encode($data);
} catch (Exception $e) {
    echo '[]';
}
