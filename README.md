# bshong

Mã nguồn ứng dụng quản lý phòng khám.

Để cấu hình kết nối cơ sở dữ liệu, sao chép `lp-config.example.php` thành `lp-config.php` và điền thông tin máy chủ, tài khoản, mật khẩu, tên cơ sở dữ liệu của môi trường triển khai.

Cấu hình chứa mật khẩu, log, mã QR đã sinh và dữ liệu tải lên được giữ ở máy cục bộ và không đưa vào Git. Các thư mục `log/error`, `QRimg` và `frames/uploads` cần có quyền ghi khi chạy ứng dụng.

## Tài liệu và skill dự án

- [ARCHITECTURE.md](ARCHITECTURE.md): kiến trúc, module, luồng xử lý và schema tham khảo cho AI.
- [Skill bshong-development](.agents/skills/bshong-development/SKILL.md): hướng dẫn AI làm việc với source PHP legacy và quy trình cập nhật database của dự án.

## Cập nhật cấu trúc database

Dự án **không dùng migration**. Mỗi thay đổi bảng, cột, index hoặc ràng buộc phải có một file SQL riêng trong [scripts/sql/](scripts/sql/README.md), để người triển khai copy chạy ở tab **SQL** của phpMyAdmin.

Đặt tên file theo mẫu `YYYYMMDD_NNN_mo_ta_thay_doi.sql`, ví dụ `20261130_001_add_column_pk_phieukhamphusan.sql`. Chạy các file cần thiết theo thứ tự ngày và số thứ tự, sau khi chọn đúng database. File [TEMPLATE.sql](scripts/sql/TEMPLATE.sql) chỉ là mẫu, không phải bản cập nhật cần chạy.

Khi sửa code cần schema mới, thêm script SQL trong cùng thay đổi và cập nhật tài liệu liên quan. Với đơn thuốc, phải xét cả `pk_donthuoc` và các bảng `pk_donthuocMMYYYY` đã tồn tại. Ứng dụng không tự chạy các script này khi khởi động.
