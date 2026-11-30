<?php
if (!isset($_SESSION)) session_start();
require_once dirname(__DIR__) . '/classes/pk_namkhoa.php';
header('Content-Type: text/html; charset=utf-8');
function namkhoa_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function namkhoa_text($value) { return nl2br(namkhoa_escape($value)); }
try {
    if (!pk_namkhoa::dangNhap()) { http_response_code(403); throw new RuntimeException('AUTH'); }
    $mahs = isset($_GET['mahs']) ? $_GET['mahs'] : '';
    if (!pk_namkhoa::maHopLe($mahs)) { http_response_code(400); throw new RuntimeException('INVALID'); }
    $service = new pk_namkhoa();
    $state = $service->trangThai($mahs);
    if ($state['loai'] !== pk_namkhoa::LOAI) { http_response_code(404); throw new RuntimeException('NOT_FOUND'); }
    $data = $service->chiTiet($mahs);
    if (!$data) { http_response_code(404); throw new RuntimeException('NOT_FOUND'); }
    $coso = $service->coSo();
    if (!$coso) $coso = array('tenphongkham'=>'', 'diachiphongkham'=>'', 'tell'=>'', 'icon'=>'', 'tenbacsi'=>'', 'mabs'=>'');
} catch (Exception $e) {
    if (http_response_code() < 400) http_response_code(503);
    $code = $e instanceof PDOException ? 'ERROR' : $e->getMessage();
    echo '<!doctype html><meta charset="utf-8"><p>' . namkhoa_escape(pk_namkhoa::thongBao($code)) . '</p>';
    exit;
}
$tenbacsi = $data['tenbacsi_hoso'];
if (!$tenbacsi && (!$data['mabs'] || $data['mabs'] === $coso['mabs'])) $tenbacsi = $coso['tenbacsi'];
if (!$tenbacsi && $data['mabs']) $tenbacsi = 'Mã bác sĩ: ' . $data['mabs'];
$bmi = $data['bmi'];
$height = str_replace(',', '.', $data['chieucao']);
$weight = str_replace(',', '.', $data['cannang']);
if ($bmi === '' || $bmi === null) {
    if (is_numeric($height) && is_numeric($weight) && (float)$height > 0 && (float)$weight > 0) {
        $bmi = round((float)$weight / pow((float)$height / 100, 2), 1);
    }
}
$ngay = DateTime::createFromFormat('Y-m-d H:i:s', $data['ngaykham']);
$gioitinh = $data['gioitinh'] === null ? '' : ((int)$data['gioitinh'] === 1 ? 'Nam' : 'Nữ');
$logo = isset($coso['icon']) ? trim($coso['icon']) : '';
if (strpos($logo, ':') !== false && !preg_match('~^(https?://|data:image/(png|jpeg|gif|webp);base64,)~i', $logo)) $logo = '';
$preview = isset($_GET['in']) && $_GET['in'] === '0';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>PHIẾU KHÁM NAM KHOA</title>
    <script src="../js/jquery-1.11.1.js"></script>
    <script src="../js/jquery.print.js"></script>
    <style>
        @page { size: A4 portrait; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #000; font: 11pt 'Times New Roman', serif; background: #eee; }
        #a4 { width: 186mm; min-height: 273mm; padding: 3mm; margin: 0 auto; background: white; }
        .coso { font-size: 9pt; line-height: 1.3; }
        .coso .thongtin-coso { color: #0177B7; }
        .coso strong { font-size: 10pt; }
        .logo { width: 15mm; padding-right: 2mm; }
        .logo img { display: block; max-width: 12mm; max-height: 12mm; }
        .mahs { width: 39mm; text-align: right; font-size: 9pt; }
        h1 { text-align: center; color: red; font-size: 16pt; margin: 3mm 0 5mm; }
        h2 { font-size: 11pt; font-style: italic; margin: 3mm 0 1mm; }
        table { border-collapse: collapse; width: 100%; table-layout: fixed; }
        td, th { text-align: left; vertical-align: top; padding: .6mm 0; overflow-wrap: break-word; word-wrap: break-word; }
        .tongquat td { padding-left: 5mm; }
        .khamnam > tbody > tr > td { width: 50%; }
        .khamnam > tbody > tr > td:first-child { padding-right: 5mm; }
        .khamnam .side td:first-child { width: 54%; }
        .text { white-space: normal; overflow-wrap: break-word; word-wrap: break-word; line-height: 1.25; }
        .section { margin-bottom: 1mm; }
        .benhsu { margin-bottom: 6mm; }
        .label { font-style: italic; font-weight: bold; }
        .icd { width: 29%; text-align: right; padding-left: 3mm; }
        .sign { margin: 3mm 0 0 auto; width: 48%; text-align: center; break-inside: avoid; page-break-inside: avoid; }
        .signature-space { height: 22mm; }
        tr { break-inside: avoid; page-break-inside: avoid; }
        .toolbar { text-align: center; padding: 10px; }
        @media print { body { background: white; } #a4 { width: auto; min-height: 0; margin: 0; padding: 0; } .toolbar { display: none; } }
    </style>
</head>
<body>
<?php if (!$preview) { ?><div class="toolbar"><button onclick="$('#a4').print()">In phiếu nam khoa</button></div><?php } ?>
<main id="a4">
    <table class="coso">
        <tr>
            <?php if ($logo !== '') { ?><td class="logo"><img src="<?php echo namkhoa_escape($logo); ?>" alt="Logo cơ sở"></td><?php } ?>
            <td class="thongtin-coso">
                <strong><?php echo namkhoa_escape($coso['tenphongkham']); ?></strong><br>
                <?php echo namkhoa_escape($coso['diachiphongkham']); ?>
                <?php if ($coso['tell']) { ?><br>Điện thoại: <?php echo namkhoa_escape($coso['tell']); ?><?php } ?>
            </td>
            <td class="mahs">Mã hồ sơ<br><b><?php echo namkhoa_escape($mahs); ?></b><br>IDBN: <b><?php echo namkhoa_escape($data['idbn']); ?></b></td>
        </tr>
    </table>
    <h1>PHIẾU KHÁM NAM KHOA</h1>
    <table>
        <tr><td style="width:55%">Họ và tên: <b><?php echo namkhoa_escape($data['hotenbn']); ?></b></td><td>Năm sinh: <?php echo namkhoa_escape($data['ngaysinh']); ?></td><td style="width:20%">Giới tính: <?php echo namkhoa_escape($gioitinh); ?></td></tr>
        <tr><td colspan="3">Địa chỉ: <?php echo namkhoa_escape($data['diachi']); ?></td></tr>
    </table>
    <div class="section text"><span class="label">LÝ DO KHÁM BỆNH:</span> <?php echo namkhoa_text($data['lydokham']); ?></div>
    <div class="section text benhsu">Bệnh sử: <?php echo namkhoa_text($data['benhsu_namkhoa']); ?></div>
    <h2>KHÁM TỔNG QUÁT:</h2>
    <table class="tongquat">
        <tr><td>Mạch: <?php echo namkhoa_escape($data['mach']); ?> l/p</td><td>Huyết áp: <?php echo namkhoa_escape($data['huyetap']); ?> mmHg</td><td>Nhiệt độ: <?php echo namkhoa_escape($data['nhietdo']); ?> °C</td></tr>
        <tr><td>Cân nặng: <?php echo namkhoa_escape($data['cannang']); ?> kg</td><td>Chiều cao: <?php echo namkhoa_escape($data['chieucao']); ?> cm</td><td>BMI: <?php echo namkhoa_escape($bmi); ?></td></tr>
    </table>
    <h2>KHÁM NAM:</h2>
    <table class="khamnam">
        <tr>
            <td><table class="side">
                <tr><td>TH (T): <?php echo namkhoa_escape($data['tinhhoan_trai_kichthuoc']); ?></td><td>Mật độ: <?php echo namkhoa_escape($data['tinhhoan_trai_matdo']); ?></td></tr>
                <tr><td colspan="2">Ống dẫn tinh (T): <?php echo namkhoa_escape($data['ongdantinh_trai']); ?></td></tr>
                <tr><td colspan="2">Mào tinh (T): <?php echo namkhoa_escape($data['maotinh_trai']); ?></td></tr>
            </table></td>
            <td><table class="side">
                <tr><td>TH (P): <?php echo namkhoa_escape($data['tinhhoan_phai_kichthuoc']); ?></td><td>Mật độ: <?php echo namkhoa_escape($data['tinhhoan_phai_matdo']); ?></td></tr>
                <tr><td colspan="2">Ống dẫn tinh (P): <?php echo namkhoa_escape($data['ongdantinh_phai']); ?></td></tr>
                <tr><td colspan="2">Mào tinh (P): <?php echo namkhoa_escape($data['maotinh_phai']); ?></td></tr>
            </table></td>
        </tr>
    </table>
    <div class="section text">Các bất thường khác: <?php echo namkhoa_text($data['namkhoa_batthuongkhac']); ?></div>
    <h2>XÉT NGHIỆM:</h2>
    <div class="section text">Tinh dịch đồ: <?php echo namkhoa_text($data['tinhdichdo']); ?></div>
    <div class="section text">Các xét nghiệm khác: <?php echo namkhoa_text($data['xetnghiem_khac']); ?></div>
    <table class="section text">
        <tr><td><span class="label">CHẨN ĐOÁN:</span> <?php echo namkhoa_text($data['chandoan']); ?></td><td class="icd"><b>Mã ICD:</b> <?php echo namkhoa_escape($data['maicd']); ?></td></tr>
    </table>
    <div class="section text"><span class="label">HƯỚNG XỬ TRÍ:</span> <?php echo namkhoa_text($data['huongxutri']); ?></div>
    <div class="section text"><span class="label">LỜI DẶN:</span> <?php echo namkhoa_text($data['loidan']); ?></div>
    <div class="sign">
        <i><?php echo $ngay ? namkhoa_escape('Ngày ' . $ngay->format('d') . ' tháng ' . $ngay->format('m') . ' năm ' . $ngay->format('Y')) : ''; ?></i><br>
        <b>BS. KÝ TÊN</b>
        <div class="signature-space"></div>
        <b><?php echo namkhoa_escape($tenbacsi); ?></b>
    </div>
</main>
<?php if (!$preview) { ?><script>$(function() { $('#a4').print(); });</script><?php } ?>
</body>
</html>
