<?php
if (!isset($_SESSION)) session_start();
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    if (!pk_namkhoa::dangNhap()) { echo 'ERROR_AUTH'; exit; }
    $mahs = isset($_POST['_mahs']) ? $_POST['_mahs'] : '';
    $service = new pk_namkhoa();
    $service->xoaMau($mahs);
} catch (Exception $e) {
    echo 'ERROR';
}
