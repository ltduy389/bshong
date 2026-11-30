<?php
/** Phiếu nam khoa: dùng khóa mahs thật, prepared statements và transaction. PHP 5.4. */
class pk_namkhoa
{
    const LOAI = 'khamnamkhoa';
    private $pdo;

    public function __construct($pdo = null)
    {
        if ($pdo === null) {
            require_once dirname(__DIR__) . '/lp-config.php';
            $config = new SystemConfig();
            $pdo = new PDO('mysql:host=' . $config->Get_server() . ';dbname=' . $config->Get_database() . ';charset=utf8',
                $config->Get_username(), $config->Get_password(),
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false));
        }
        $this->pdo = $pdo;
    }

    public static function dangNhap()
    {
        return isset($_SESSION['manguoidung_pkdk']) && is_string($_SESSION['manguoidung_pkdk'])
            && $_SESSION['manguoidung_pkdk'] !== '';
    }

    public static function maHopLe($mahs)
    {
        return is_string($mahs) && preg_match('/^[A-Za-z0-9_-]{1,20}$/D', $mahs);
    }

    public static function cacTruong()
    {
        return array(
            'tinhhoan_trai_kichthuoc' => 100, 'tinhhoan_trai_matdo' => 100,
            'ongdantinh_trai' => 100, 'maotinh_trai' => 100,
            'tinhhoan_phai_kichthuoc' => 100, 'tinhhoan_phai_matdo' => 100,
            'ongdantinh_phai' => 100, 'maotinh_phai' => 100,
            'namkhoa_batthuongkhac' => 0, 'tinhdichdo' => 0, 'xetnghiem_khac' => 0,
            'benhsu_namkhoa' => 0, 'maicd' => 20, 'huongxutri' => 0
        );
    }

    private function query($sql, $values = array())
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt;
    }

    private function kiemTraSchema($mau = false)
    {
        $table = $mau ? 'pk_phieukhamphusan_mau' : 'pk_phieukhamphusan';
        $columns = $this->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?", array($table))->fetchAll(PDO::FETCH_COLUMN);
        foreach (self::cacTruong() as $field => $limit) {
            if (!in_array($field, $columns, true)) throw new RuntimeException($mau ? 'SCHEMA_MAU' : 'SCHEMA');
        }
    }

    private function maMau($mahs)
    {
        if (!is_string($mahs) || !preg_match('/^[A-Za-z0-9_-]{1,50}$/D', $mahs)) throw new InvalidArgumentException('INVALID');
    }

    public function luuMau($input)
    {
        $name = $this->nhanTruong($input, array('tenmau'=>255));
        if (trim($name['tenmau']) === '') throw new InvalidArgumentException('TENMAU');
        $this->kiemTraSchema(true);
        $data = $this->nhanTruong($input, self::cacTruong());
        $data = array_merge($data, $this->nhanTruong($input, array('lydokham'=>0, 'chandoan'=>0, 'loidan'=>0,
            'mach'=>50, 'huyetap'=>50, 'nhietdo'=>50, 'cannang'=>50, 'chieucao'=>50, 'bmi'=>50, 'nhiptho'=>50)));
        $random = openssl_random_pseudo_bytes(12);
        if ($random === false) throw new RuntimeException('ERROR');
        // Mã mẫu độc lập với mahs khám; không cập nhật phiếu hay hồ sơ của bệnh nhân.
        $data['mahs'] = 'MNK' . bin2hex($random);
        $data['tenmau'] = trim($name['tenmau']);
        $data['loai'] = self::LOAI;
        $this->query('INSERT INTO pk_phieukhamphusan_mau (`' . implode('`, `', array_keys($data)) . '`)
            VALUES (' . implode(', ', array_fill(0, count($data), '?')) . ')', array_values($data));
        return $data['mahs'];
    }

    public function danhSachMau($loai, $search = '')
    {
        if (!is_string($search) || !mb_check_encoding($search, 'UTF-8') || mb_strlen($search, 'UTF-8') > 255) {
            throw new InvalidArgumentException('INVALID');
        }
        $where = $loai === self::LOAI ? 'loai = ?' : '(loai IS NULL OR loai <> ?)';
        return $this->query('SELECT mahs, tenmau, loai FROM pk_phieukhamphusan_mau WHERE ' . $where .
            ' AND tenmau LIKE ? ORDER BY id', array(self::LOAI, '%' . $search . '%'))->fetchAll(PDO::FETCH_ASSOC);
    }

    public function layMau($mahs, $loai)
    {
        $this->maMau($mahs);
        $data = $this->query('SELECT * FROM pk_phieukhamphusan_mau WHERE mahs = ?', array($mahs))->fetch(PDO::FETCH_ASSOC);
        if (!$data) throw new RuntimeException('MAU_NOT_FOUND');
        if (($loai === self::LOAI) !== ($data['loai'] === self::LOAI)) throw new RuntimeException('MAU_TYPE');
        if ($data['loai'] === self::LOAI) $this->kiemTraSchema(true);
        return $data;
    }

    public function xoaMau($mahs)
    {
        $this->maMau($mahs);
        $this->query('DELETE FROM pk_phieukhamphusan_mau WHERE mahs = ?', array($mahs));
    }

    public function trangThai($mahs)
    {
        if (!self::maHopLe($mahs)) throw new InvalidArgumentException('INVALID');
        $row = $this->query('SELECT hs.mahs, pk.mahs AS phieu_mahs, pk.loai FROM pk_hoso hs
            LEFT JOIN pk_phieukhamphusan pk ON pk.mahs = hs.mahs WHERE hs.mahs = ?', array($mahs))->fetch(PDO::FETCH_ASSOC);
        if (!$row) throw new RuntimeException('NOT_FOUND');
        return $row;
    }

    public function chiTiet($mahs)
    {
        $state = $this->trangThai($mahs);
        if ($state['loai'] === self::LOAI) $this->kiemTraSchema();
        return $this->query('SELECT hs.*, pk.*, hs.mahs AS mahs, hs.id AS idhs,
            bn.id AS idbn, bn.hotenbn, bn.ngaysinh, bn.gioitinh, bn.diachi,
            bn.tiensubenh, bn.tiensubanthan, bn.tiensugiadinh, bn.benhsu,
            nd.tennguoidung AS tenbacsi_hoso
            FROM pk_hoso hs INNER JOIN pk_benhnhan bn ON bn.id = hs.mabn
            INNER JOIN pk_phieukhamphusan pk ON pk.mahs = hs.mahs
            LEFT JOIN pk_nguoidung nd ON nd.manguoidung = hs.mabs
            WHERE hs.mahs = ?', array($mahs))->fetch(PDO::FETCH_ASSOC);
    }

    public function coSo()
    {
        return $this->query('SELECT tenphongkham, diachiphongkham, tell, icon, tenbacsi, mabs
            FROM pk_thongtinphongkham ORDER BY id LIMIT 1')->fetch(PDO::FETCH_ASSOC);
    }

    private function nhanTruong($input, $fields)
    {
        $data = array();
        foreach ($fields as $field => $limit) {
            $value = isset($input['_' . $field]) ? $input['_' . $field] : '';
            if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) throw new InvalidArgumentException('INVALID');
            if (($limit && mb_strlen($value, 'UTF-8') > $limit) || strlen($value) > 65535) {
                throw new InvalidArgumentException('TOO_LONG');
            }
            $data[$field] = $value;
        }
        return $data;
    }

    private function ngay($value, $optional)
    {
        if (!is_string($value)) throw new InvalidArgumentException('INVALID_DATE');
        if ($optional && $value === '') return '0000-00-00 00:00:00';
        $date = DateTime::createFromFormat('!d/m/Y', $value);
        if (!$date || $date->format('d/m/Y') !== $value) throw new InvalidArgumentException('INVALID_DATE');
        return $date->format('Y-m-d') . ' 00:00:00';
    }

    private function capNhat($table, $data, $mahs)
    {
        $set = array();
        foreach ($data as $field => $value) $set[] = '`' . $field . '` = ?';
        $values = array_values($data);
        $values[] = $mahs;
        $this->query('UPDATE `' . $table . '` SET ' . implode(', ', $set) . ' WHERE mahs = ?', $values);
    }

    public function luu($mahs, $input, $user)
    {
        if (!self::maHopLe($mahs)) throw new InvalidArgumentException('INVALID');
        $phieu = $this->nhanTruong($input, self::cacTruong());
        $hoso = $this->nhanTruong($input, array('lydokham'=>0, 'chandoan'=>0, 'loidan'=>0,
            'mach'=>50, 'huyetap'=>50, 'nhietdo'=>50, 'cannang'=>50, 'chieucao'=>50, 'bmi'=>50, 'nhiptho'=>50));
        $hoso['ngaykham'] = $this->ngay(isset($input['_ngaykham']) ? $input['_ngaykham'] : '', false);
        $hoso['ngaytaikham'] = $this->ngay(isset($input['_ngaytaikham']) ? $input['_ngaytaikham'] : '', true);
        $this->pdo->beginTransaction();
        try {
            // Khóa hồ sơ trước cả khi chưa có phiếu, tránh hai lần thêm cùng mahs.
            $old = $this->query('SELECT mahs, mabn, mabs, ngaykham FROM pk_hoso WHERE mahs = ? FOR UPDATE', array($mahs))->fetch(PDO::FETCH_ASSOC);
            if (!$old) throw new RuntimeException('NOT_FOUND');
            $patient = $this->query('SELECT id FROM pk_benhnhan WHERE id = ?', array($old['mabn']))->fetchColumn();
            if (!$patient) throw new RuntimeException('NOT_FOUND');
            $existing = $this->query('SELECT mahs, loai FROM pk_phieukhamphusan WHERE mahs = ? FOR UPDATE', array($mahs))->fetch(PDO::FETCH_ASSOC);
            if ($existing && $existing['loai'] !== self::LOAI) throw new RuntimeException('CONFLICT');
            $this->kiemTraSchema();
            $phieu['loai'] = self::LOAI;
            if ($existing) {
                // Ghi cả chuỗi rỗng để người dùng xóa được nội dung tùy chọn.
                $this->capNhat('pk_phieukhamphusan', $phieu, $mahs);
            } else {
                $phieu['mahs'] = $mahs;
                $this->query('INSERT INTO pk_phieukhamphusan (`' . implode('`, `', array_keys($phieu)) . '`)
                    VALUES (' . implode(', ', array_fill(0, count($phieu), '?')) . ')', array_values($phieu));
            }
            if (substr($old['ngaykham'], 0, 10) === substr($hoso['ngaykham'], 0, 10)) $hoso['ngaykham'] = $old['ngaykham'];
            $hoso['mabs'] = $old['mabs'] !== null && $old['mabs'] !== '' ? $old['mabs'] : $user;
            $hoso['tinhtrang'] = 1;
            $this->capNhat('pk_hoso', $hoso, $mahs);
            $this->pdo->commit();
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public static function thongBao($code)
    {
        $messages = array(
            'AUTH'=>'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.',
            'INVALID'=>'Mã hồ sơ hoặc dữ liệu không hợp lệ.',
            'INVALID_DATE'=>'Ngày khám hoặc ngày tái khám không hợp lệ (dd/mm/yyyy).',
            'TOO_LONG'=>'Nội dung nhập vượt độ dài cho phép.',
            'NOT_FOUND'=>'Không tìm thấy hồ sơ khám và bệnh nhân tương ứng.',
            'CONFLICT'=>'Hồ sơ này đã có phiếu khám loại khác. Vui lòng tạo hồ sơ mới để lưu phiếu nam khoa.',
            'SCHEMA'=>'Chưa cập nhật đủ cột nam khoa. Vui lòng chạy script SQL nam khoa trước khi sử dụng.',
            'SCHEMA_MAU'=>'Chưa cập nhật cột cho mẫu nam khoa. Vui lòng chạy script SQL 002 cho bảng phiếu mẫu.',
            'TENMAU'=>'Tên mẫu không được bỏ trống.',
            'MAU_NOT_FOUND'=>'Không tìm thấy phiếu mẫu. Vui lòng tải lại danh sách mẫu.',
            'MAU_TYPE'=>'Phiếu mẫu không thuộc nhóm khám đang chọn.'
        );
        return isset($messages[$code]) ? $messages[$code] : 'Không thể xử lý phiếu nam khoa. Vui lòng thử lại.';
    }
}
