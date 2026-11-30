# bshong

Mã nguồn ứng dụng quản lý phòng khám.

Để cấu hình kết nối cơ sở dữ liệu, sao chép `lp-config.example.php` thành `lp-config.php` và điền thông tin máy chủ, tài khoản, mật khẩu, tên cơ sở dữ liệu của môi trường triển khai.

Cấu hình chứa mật khẩu, log, mã QR đã sinh và dữ liệu tải lên được giữ ở máy cục bộ và không đưa vào Git. Các thư mục `log/error`, `QRimg` và `frames/uploads` cần có quyền ghi khi chạy ứng dụng.
