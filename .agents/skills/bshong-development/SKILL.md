---
name: bshong-development
description: Phát triển và sửa lỗi trong source BSHONG PHP legacy, bao gồm chuẩn bị script SQL cập nhật bảng/cột để chạy thủ công bằng phpMyAdmin. Dùng khi làm việc trong repository BSHONG; không áp dụng quy ước này cho dự án khác.
---

# Làm việc với BSHONG

Skill này thuộc repository BSHONG. Từ thư mục chứa skill, đi lên ba cấp để đến thư mục gốc dự án. Đọc phần liên quan trong [ARCHITECTURE.md](../../../ARCHITECTURE.md) trước khi thay đổi luồng nghiệp vụ; tài liệu có chỉ mục file, schema tham khảo và các phần chưa đọc được do Zend Guard.

## Cập nhật bảng, cột và index

Dự án **không dùng migration**. Khi yêu cầu phát triển làm thay đổi cấu trúc database, luôn tạo file `.sql` riêng trong `scripts/sql/`, đi kèm phần code cần schema mới. Áp dụng cho tạo/sửa bảng, thêm/sửa/xóa cột, index và ràng buộc.

Đọc [quy ước script SQL](../../../scripts/sql/README.md); sao chép [TEMPLATE.sql](../../../scripts/sql/TEMPLATE.sql) khi soạn file mới. Đặt tên `YYYYMMDD_NNN_mo_ta_thay_doi.sql`, chọn số tiếp theo sau khi xem các file trong ngày. File đã được dùng để triển khai được giữ nguyên; thay đổi tiếp bằng file mới.

SQL được người triển khai copy chạy trong tab SQL của phpMyAdmin, trên database đã chọn. Viết SQL độc lập, không phụ thuộc PHP/Composer/Artisan; không đưa lệnh migration hoặc cơ chế tự chạy SQL vào ứng dụng. Không ghi tên database cục bộ cố định, mật khẩu hay dữ liệu bệnh nhân vào script.

Trước khi viết DDL, đối chiếu schema và phiên bản MySQL/MariaDB của môi trường đích từ bằng chứng sẵn có. Nếu chưa truy cập được môi trường đích, ghi rõ giả định và điều kiện áp dụng. Không coi mọi biến thể `IF NOT EXISTS` đều tương thích giữa MySQL và MariaDB.

Mỗi file ghi mục đích, phạm vi, phụ thuộc, điều kiện trước khi chạy, SQL cập nhật, câu kiểm tra sau thay đổi và khả năng chạy lại. Nếu cần hoàn tác, mô tả riêng; không để lệnh hoàn tác đang hoạt động cuối file cập nhật. Không hứa `ROLLBACK` có thể hoàn tác DDL.

Đặc biệt với đơn thuốc, kiểm tra bảng cơ sở `pk_donthuoc` cùng các bảng tháng `pk_donthuocMMYYYY` đã tồn tại. Tạo bảng tháng mới bằng `LIKE pk_donthuoc` không sửa các bảng cũ; script phải xử lý hoặc ghi rõ phạm vi các bảng tháng bị tác động.

Mặc định của quy trình này là bàn giao file cho người dùng chạy thủ công qua phpMyAdmin. Việc tạo script không có nghĩa script đã được chạy hoặc database đã đổi. Khi báo cáo hoàn thành, nêu đường dẫn file, thứ tự áp dụng nếu có và trạng thái đã/chưa thực thi. Chỉ thay đổi database khi có chỉ dẫn thực thi phù hợp với phạm vi và quyền đã được cấp trong phiên.

Cập nhật [README.md](../../../README.md) hoặc [ARCHITECTURE.md](../../../ARCHITECTURE.md) khi thay đổi làm tài liệu sai; không trình bày schema dự kiến như schema đã xác minh trên database.

## Các ràng buộc quan trọng của source

- Đây là ứng dụng PHP theo URL file trực tiếp, dùng cả lớp `dataservice`/`oppinc` và Eloquent chép tay; không phải dự án Laravel đầy đủ.
- Runtime hiện dùng PHP 5.4 x86 NTS và Zend Guard Loader. Không sửa, format hay chuyển encoding file Zend Guard như text; nội bộ mã hóa phải được ghi là chưa xác minh nếu chỉ có nơi gọi.
- Tìm cả caller trong `frames/`, action nhận request, lớp dữ liệu và schema trước khi sửa field hoặc phản hồi. Một số endpoint trả text/HTML, một số trả JSON; giữ hợp đồng với caller.
- `mabn` trong hồ sơ và phiếu hình ảnh thường chứa `pk_benhnhan.id`; không đổi quan hệ chỉ dựa vào tên cột. Model Eloquent có thể khai báo khóa khác PRIMARY KEY thật.
- Một số hàm lấy đơn có thể tạo bảng; action `donthuoc_mau_chitiet_json.php` có thể xóa đơn hiện tại rồi thêm thuốc mẫu. Không chạy endpoint chỉ để thăm dò mà chưa xem tác dụng phụ.
- Các kết nối thật nằm trong `lp-config.php` và không được đưa vào Git/tài liệu. Ảnh/XML khám bệnh và log không dùng làm dữ liệu mẫu cho AI.
