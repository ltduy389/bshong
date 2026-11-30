# Script cập nhật cấu trúc database

Thư mục này lưu các thay đổi cấu trúc bảng/cột, index và ràng buộc dưới dạng SQL để copy chạy thủ công bằng phpMyAdmin. Dự án không dùng migration hoặc cơ chế tự chạy file SQL.

## Quy ước file

Mỗi thay đổi schema có một file `.sql` mới, được lưu trong Git cùng phần code cần thay đổi đó:

```text
scripts/sql/
├── README.md
├── TEMPLATE.sql
├── YYYYMMDD_001_mo_ta_thay_doi.sql
└── YYYYMMDD_002_mo_ta_thay_doi_tiep_theo.sql
```

- `YYYYMMDD` là ngày tạo; `NNN` là số thứ tự ba chữ số trong ngày. Kiểm tra các file đã có trước khi chọn số tiếp theo.
- Mô tả ngắn bằng chữ thường không dấu, dùng dấu gạch dưới; ưu tiên nêu bảng hoặc cột bị tác động.
- Ví dụ tên: `20261130_001_add_column_pk_phieukhamphusan.sql`. Đây chỉ là ví dụ đặt tên, không phải script đã tồn tại.
- Lưu UTF-8. Dùng SQL tương thích phiên bản MySQL/MariaDB của môi trường sẽ chạy.
- File đã được sử dụng để triển khai được giữ nguyên; sửa tiếp bằng file mới. Có thể chỉnh bản nháp chưa được áp dụng.
- `TEMPLATE.sql` là mẫu để sao chép, không nằm trong thứ tự các bản cập nhật.

## Nội dung một script

Dựa trên [TEMPLATE.sql](TEMPLATE.sql), ghi đủ thông tin phục vụ người copy chạy:

1. Mục đích, bảng/cột bị tác động và file SQL cần chạy trước nếu có.
2. Điều kiện trước khi chạy, phiên bản database được hỗ trợ và việc có thể chạy lại hay không.
3. Câu kiểm tra schema trước thay đổi.
4. Các câu SQL cập nhật thực tế; thêm bước chuyển dữ liệu nếu thay đổi kiểu hoặc ràng buộc cần đến nó.
5. Câu kiểm tra schema sau thay đổi và kết quả mong đợi.
6. Ghi chú hoàn tác hoặc khôi phục nếu cần. Giữ lệnh hoàn tác ở dạng comment hoặc trong một file riêng không nằm trong dãy chạy mặc định.

Không ghi mật khẩu, tài khoản kết nối, dữ liệu bệnh nhân hoặc tên database cục bộ cố định vào script. Người chạy chọn database trong phpMyAdmin; có thể dùng `SELECT DATABASE()` để kiểm tra database hiện được chọn. Không đặt lệnh `USE` trỏ cứng vào database của máy phát triển.

Script cần copy trực tiếp vào tab SQL: không phụ thuộc PHP, Composer, Artisan, lệnh shell hoặc công cụ migration. Nếu dùng cú pháp như `ADD COLUMN IF NOT EXISTS`, phải xác minh môi trường đích hỗ trợ; không mặc định cú pháp MariaDB và MySQL giống nhau.

Không bắt buộc mọi script phải chạy lại được. Nếu thao tác chưa có kiểm tra để chạy lặp an toàn, ghi rõ chỉ chạy một lần cùng điều kiện schema cần có. Không ghi "có thể chạy lại" khi chưa có cơ chế tương ứng.

## Cách chạy bằng phpMyAdmin

1. Xem file SQL và các điều kiện áp dụng; sao lưu phần dữ liệu bị tác động khi thay đổi có thể làm mất hoặc biến đổi dữ liệu.
2. Chọn đúng database trong thanh bên của phpMyAdmin, mở tab **SQL**.
3. Mở file cập nhật cần chạy, copy toàn bộ nội dung và thực thi.
4. Kiểm tra thông báo, kết quả các câu kiểm tra và schema trong tab **Structure**. Nếu lỗi, xem những câu nào đã được áp dụng trước khi chạy tiếp hoặc chạy lại.
5. Tiếp tục các file còn thiếu theo thứ tự `YYYYMMDD_NNN`. Ghi nhận file đã chạy theo môi trường trong ghi chú triển khai; repository không tự theo dõi trạng thái áp dụng.

Không mặc định `START TRANSACTION`/`ROLLBACK` sẽ hoàn tác được các lệnh DDL như `ALTER TABLE`, `CREATE TABLE`. Không để lệnh hoàn tác đang hoạt động ở cuối cùng file cập nhật: người dùng copy toàn bộ file sẽ vô tình đảo ngược thay đổi ngay sau khi áp dụng.

## Quy tắc riêng của BSHONG

- Các bảng đơn thuốc có tên `pk_donthuocMMYYYY`. Khi đổi schema đơn thuốc, xử lý cả bảng mẫu `pk_donthuoc` và các bảng tháng đã tồn tại, hoặc ghi rõ phạm vi áp dụng có chủ đích. Các bảng tháng cũ hiện không hoàn toàn đồng nhất schema.
- Lấy danh sách bảng từ metadata trước khi viết SQL tác động nhiều tháng. Nếu script chỉ cập nhật các tháng cố định, ghi rõ phạm vi; nếu phát sinh thêm bảng tháng thì cần bổ sung bước xử lý phù hợp.
- Tạo bảng tháng mới bằng `CREATE TABLE ... LIKE pk_donthuoc` kế thừa cấu trúc bảng mẫu lúc tạo, không cập nhật ngược các bảng tháng cũ.
- Không giả định mọi cột `id` là PRIMARY KEY. Đọc schema thực tế và nơi dùng trong code trước khi thay đổi khóa, kiểu hoặc quan hệ.
- Nếu tính năng mới cần một cột/bảng, bàn giao cả code và script SQL, chỉ rõ thứ tự áp dụng. Không đưa `ALTER TABLE` tự chạy vào request PHP thay cho file cập nhật.
- Cập nhật [ARCHITECTURE.md](../../ARCHITECTURE.md) nếu cấu trúc, quan hệ hoặc quy ước nghiệp vụ trong tài liệu bị thay đổi. Schema trong tài liệu là ảnh chụp khảo sát, không tự đồng bộ khi SQL được áp dụng.

Thư mục `scripts/` hiện được IIS chặn truy cập HTTP bằng hidden segment; các file ở đây phục vụ triển khai trực tiếp từ repository.
