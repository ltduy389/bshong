<?php
    date_default_timezone_set('Asia/Ho_Chi_Minh');
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');

    if (!isset($_SESSION)) {
        session_start();
    }

    spl_autoload_register(function ($TenLop) {
        $file = __DIR__ . '/classes/' . $TenLop . '.php';
        if (is_readable($file)) {
            require_once($file);
        } else {
            trigger_error("The class '" . $TenLop . "' could not be loaded.");
        }
    });

    $user = isset($_POST['_user']) && is_string($_POST['_user']) ? $_POST['_user'] : '';
    $pass = isset($_POST['_pass']) && is_string($_POST['_pass']) ? $_POST['_pass'] : '';
    $value = '';

    if ($user === '' || $pass === '') {
        echo 'Tên đăng nhập hoặc mật khẩu không được để trống !';
        exit;
    }

    $service = new dataservice();
    $data = $service->GetUserForLogin($user);
    $valid = false;

    if (is_array($data) && count($data) === 1 && isset($data[0]['matkhau'])) {
        // Preserve compatibility with the existing legacy password storage.
        $decoded = base64_decode($data[0]['matkhau'], true);
        if ($decoded !== false) {
            $parts = explode('LEODUY', $decoded);
            $valid = isset($parts[1]) && $pass === $parts[1];
        }
    }

    if ($valid) {
        if (session_regenerate_id(true)) {
            $_SESSION["manguoidung_pkdk"] = $data[0]['manguoidung'];
            $_SESSION["tennguoidung_pkdk"] = $data[0]['tennguoidung'];
        } else {
            $value = 'Không thể khởi tạo phiên đăng nhập. Vui lòng thử lại !';
        }
    } else {
        $value = 'Tên đăng nhập hoặc mật khẩu không chính xác !';
    }

    echo $value;
