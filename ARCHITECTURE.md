# Kiến trúc BSHONG — ngữ cảnh mã nguồn cho AI

> Ngày khảo sát: **30/11/2026**. Dự án: **bshong**, ứng dụng quản lý phòng khám bằng PHP trên IIS. Tài liệu mô tả source và môi trường cục bộ tại thời điểm khảo sát, phục vụ tra cứu, phân tích tác động và hỗ trợ AI sửa code. Không chứa mật khẩu, tài khoản đăng nhập thực tế hay dữ liệu hồ sơ bệnh nhân.

## 1. Phạm vi và mức độ xác minh

Ba loại thông tin được sử dụng:

- **Đọc từ source**: mã PHP đọc được, HTML, JavaScript nhúng, cấu hình, metadata thư viện và các nơi gọi thành phần mã hóa.
- **Đối chiếu database**: chỉ đọc metadata bảng, cột, index, khóa ngoại và tên routine từ `information_schema` của database được cấu hình cục bộ. Không xuất dữ liệu bản ghi.
- **Kiểm tra runtime**: kết quả chạy IIS/PHP trong phiên cấu hình máy này; không tương đương kiểm thử đầy đủ nghiệp vụ.

Phạm vi kiểm kê PHP, không tính `lp-config.php` chứa bí mật hoặc bộ runtime tải riêng:

| Khu vực | Tổng file PHP | Đọc được | Zend Guard |
| --- | ---: | ---: | ---: |
| Thư mục gốc | 7 | 5 | 2 |
| `actions/` | 70 | 44 | 26 |
| Các lớp ứng dụng trực tiếp trong `classes/` | 30 | 18 | 12 |
| `frames/` | 83 | 72 | 11 |
| **Phần ứng dụng** | **190** | **139** | **51** |
| Thư viện `classes/Illuminate/`, `classes/Symfony/` | 265 | 265 | 0 |
| Công cụ quản trị database `clmv/` | 795 | 0 | 795 |
| Các file PHP trong `phpqrcode/` | 18 | 0 | 18 |
| Các file PHP mẫu trong `js/` | 2 | 0 | 2 |
| **Toàn bộ PHP trong phạm vi kiểm kê** | **1.270** | **404** | **866** |

Các file có dấu hiệu `<?php @Zend;` chứa bytecode mã hóa. Không thể đọc thân hàm của chúng như source PHP thường. Vai trò ghi trong tài liệu của những file này được suy ra từ tên lớp, nơi gọi và hành vi đã kiểm tra; không phải kết quả giải mã. Thư viện bên thứ ba được nhận diện và đối chiếu các điểm tích hợp; tài liệu không phải bản audit từng dòng thư viện.

Không đưa nội dung `.git/`, `.runtime/`, log, ảnh tải lên, XML kết quả khám hoặc thông tin bí mật trong cấu hình vào tài liệu. Số lượng file và bảng là ảnh chụp tại ngày khảo sát, có thể thay đổi sau khi ứng dụng tạo thêm dữ liệu hoặc bảng theo tháng.

## 2. Tổng quan kiến trúc

Đây là ứng dụng PHP nguyên khối, tổ chức theo thư mục và URL file. Một request thường chạy trực tiếp một file `.php`. Không có router tập trung, controller framework hoặc bootstrap dùng chung cho mọi request.

`index.php` dựng khung ứng dụng, quản lý hiển thị đăng nhập và tải các màn hình bằng jQuery AJAX. `frames/` trả về HTML, bảng danh sách hoặc trang in. `actions/` xử lý thao tác và thường trả chuỗi hoặc JSON. `classes/` chứa lớp truy vấn, lớp dữ liệu nghiệp vụ và một phần thư viện Illuminate được chép trực tiếp vào repository.

```mermaid
flowchart TD
    Browser[Trình duyệt: jQuery, jQuery UI, CKEditor]
    IIS[IIS 10: site bshong, localhost:8085]
    PHP[FastCGI: PHP 5.4 x86 NTS + Zend Guard Loader]
    Index[index.php: đăng nhập và khung ứng dụng]
    Frames[frames/*.php: màn hình, danh sách, trang in]
    Actions[actions/*.php: đọc và ghi nghiệp vụ]
    Legacy[classes nghiệp vụ + oppinc + dataservice]
    ORM[qvDataLaravels + Eloquent Capsule]
    DB[(MariaDB / giao thức MySQL)]
    Files[(XML ảnh, kết quả, QR và log)]
    Browser --> IIS --> PHP
    PHP --> Index
    PHP --> Frames
    PHP --> Actions
    Index --> Legacy
    Frames --> Legacy
    Frames --> ORM
    Actions --> Legacy
    Actions --> ORM
    Legacy --> DB
    ORM --> DB
    Frames --> Files
    Actions --> Files
```

Hai cơ chế truy cập database tồn tại song song. Sự hiện diện của Eloquent không có nghĩa đây là một ứng dụng Laravel đầy đủ: không có `artisan`, cấu trúc `app/`, `routes/`, hay Composer manifest/lock ở thư mục gốc.

## 3. Cấu trúc thư mục

```text
bshong/
├── index.php                      # Khung giao diện, session, form đăng nhập
├── dangnhap_xuly.php               # Xác thực tài khoản
├── dangxuat_xuly.php               # Xóa giá trị hai session đăng nhập
├── lp-config.example.php          # Mẫu SystemConfig
├── lp-config.php                  # Cấu hình thực tế, được Git bỏ qua
├── function.php                   # Thư viện hàm dùng chung, Zend Guard
├── function_v2.php                # Tiện ích liên quan hash/base64, xem lưu ý bên dưới
├── leo_ConverNumberToWord.php      # Thành phần Zend Guard
├── actions/                       # Xử lý AJAX, CRUD, trả JSON/chuỗi
├── frames/                        # Màn hình, danh sách HTML, trang in
│   ├── uploads/                   # XML ảnh tạm
│   └── ketqua/                    # XML ảnh/kết quả đã lưu
├── classes/                       # Lớp nghiệp vụ và lớp truy vấn
│   ├── Illuminate/                # Component Laravel/Eloquent chép vào source
│   └── Symfony/                   # Component VarDumper chép vào source
├── js/                            # jQuery, plugin, CKEditor và tài nguyên
├── css/, fonts/, images/          # Tài nguyên giao diện
├── phpqrcode/                     # Thư viện tạo QR cùng dữ liệu/cache đi kèm
├── QRimg/                         # Ảnh QR sinh lúc chạy
├── clmv/                          # Bản phpMyAdmin đi kèm, phần PHP đã mã hóa
├── includes/                      # Hiện không có file
├── log/error/                     # Log nghiệp vụ
├── scripts/
│   ├── start-iis.ps1               # Cấu hình site/application pool IIS cục bộ
│   └── sql/                       # Script cập nhật schema thủ công qua phpMyAdmin
├── .agents/skills/bshong-development/
│   └── SKILL.md                   # Skill AI của dự án, gồm quy ước script SQL
├── .runtime/                      # PHP riêng, Zend Loader, session và log IIS/PHP
├── chromedriver.exe               # Binary có trong repo, chưa thấy nơi gọi trong PHP đọc được
└── web.config                     # Default document, PHP handler, hidden segments
```

Các file bắt đầu bằng `fr_` thường là màn hình/form; `ds*` thường là danh sách hoặc fragment; `In_*` và `*_Inketqua_leo.php` là trang in. Đây là quy ước thực tế, không phải bộ phân loại tuyệt đối: ví dụ `frames/themnguoidungxuly.php`, `frames/ghifile.php` cũng nhận request ghi dữ liệu.

## 4. Công nghệ và phụ thuộc

| Thành phần | Bằng chứng / cách sử dụng |
| --- | --- |
| PHP legacy | Môi trường cục bộ dùng PHP **5.4.45 x86 NTS**, Zend Guard Loader **3.3**, chạy bằng FastCGI. |
| IIS | Site và application pool `bshong`; pipeline Integrated, không dùng CLR, bật 32 bit. |
| MySQL/MariaDB | Cấu hình thông qua `SystemConfig`; môi trường khảo sát dùng dịch vụ MariaDB. |
| jQuery | `js/jquery-1.11.1.js`: phiên bản 1.11.1. |
| jQuery UI | `js/jquery-ui.js`: phiên bản 1.11.0; dialog, autocomplete và các widget. |
| Plugin jQuery | Validate, Alerts, LiveQuery, Migrate, plugin in; gọi từ các màn hình. |
| CKEditor | `js/ckeditor_cls/ckeditor.js`: phiên bản 4.4.4; soạn nội dung mô tả/kết luận. |
| Highcharts | Một số báo cáo nạp script từ `code.highcharts.com`; cần kết nối mạng cho phần biểu đồ đó. |
| Eloquent | `classes/Illuminate/Database/`, khởi tạo qua Capsule trong `qvLinqDatabase.php`. |
| Symfony VarDumper | Chỉ được tham chiếu qua helper debug `dd()` và source thư viện. |
| PHP QR Code | File `phpqrcode/VERSION` ghi 1.1.4; các trang in gọi `QRcode::png()`. |
| phpMyAdmin | `clmv/composer.json` nhận diện đây là công cụ quản trị MySQL đi kèm, tách khỏi luồng nghiệp vụ phòng khám. |

**Các thư viện Illuminate không đồng bộ phiên bản.** Manifest của Database khai báo nhánh 5.0 và PHP >= 5.4; Support khai báo nhánh 5.2 và PHP >= 5.5.9; VarDumper khai báo nhánh 3.1 và PHP >= 5.5.9. Không có lockfile gốc chứng minh một tập phụ thuộc thống nhất. Việc trang đăng nhập chạy trên PHP 5.4 không chứng minh mọi nhánh Eloquent/VarDumper hoạt động.

Không chạy `composer update` hay thay toàn bộ `classes/Illuminate/` khi chỉ sửa một tính năng. Có chỉnh sửa riêng trong thư viện, ít nhất ở:

- `classes/Illuminate/Database/DatabaseManager.php`: đọc trực tiếp `SystemConfig`, tạo các kết nối `mysql` và `default`, đặt `strict = false`.
- `classes/Illuminate/Database/Eloquent/Model.php`: tự định nghĩa `__ROOT__`, nạp `Support/helpers.php`.

## 5. Entry point, autoload và điều hướng

### 5.1. Khởi động giao diện

`index.php` bắt đầu session và đăng ký autoload. Nếu `$_SESSION['manguoidung_pkdk']` rỗng, trang hiển thị form đăng nhập với tiêu đề cố định, không nạp `function.php`/`lp-config.php`. Nếu có giá trị, trang nạp hai file đó, rồi nạp `frames/fr_menu.php` và gọi AJAX tải `frames/fr_timkiembenhnhan.php` vào `#noidung`.

`frames/fr_menu.php` lấy cây menu bằng lớp `menu` đã mã hóa. Các trường menu được sử dụng gồm `mamenu`, `menu_cha`, `link`, `danhmuc`, `icon`, `tenmenu`. Hàm JavaScript `ShowF(path, div, tenmenu)` thêm `.php` vào đường dẫn và tải fragment vào vùng nội dung hoặc dialog danh mục.

Vì menu được điều khiển bằng dữ liệu database, chỉ tìm đường dẫn trong HTML không đủ để xác định toàn bộ màn hình có thể truy cập. Bảng `pk_menu` cũng là một phần của cấu hình điều hướng.

### 5.2. Autoload

Có nhiều bản đăng ký `spl_autoload_register()` trong từng file:

- File ở gốc thường tìm `classes/<TenLop>.php`.
- File trong `frames/` hoặc `actions/` thường tìm `../classes/<TenLop>.php`.
- Một số file mới dùng vòng lặp tìm thư mục `classes` qua các cấp cha; tên lớp có namespace được ghép trực tiếp vào đường dẫn trên Windows.
- `qvDataLaravels.php` khai báo nhiều model trong một file, nên các endpoint Eloquent phải nạp file đó.

Không có autoloader Composer tập trung. Nhiều đường dẫn `include` và đường dẫn file dữ liệu phụ thuộc thư mục làm việc của request. Tên file, chữ hoa/chữ thường và dấu phân cách đường dẫn cần được xem xét nếu chuyển khỏi Windows.

## 6. Đăng nhập, session và định dạng phản hồi

### 6.1. Luồng xác thực

```mermaid
sequenceDiagram
    participant B as Trình duyệt
    participant L as dangnhap_xuly.php
    participant S as dataservice
    participant D as Database
    B->>L: POST _user, _pass
    L->>S: GetUserForLogin(_user)
    S->>D: SELECT tài khoản (đã escape, LIMIT 2)
    D-->>L: Kết quả truy vấn
    L->>L: base64_decode và tách chuỗi bằng LEODUY
    alt Mật khẩu khớp
        L->>L: session_regenerate_id(true)
        L->>L: Gán manguoidung_pkdk, tennguoidung_pkdk
        L-->>B: Chuỗi rỗng
        B->>B: Reload index.php
    else Thất bại
        L-->>B: Thông báo tiếng Việt
    end
```

Mật khẩu hiện được lưu dưới dạng base64 của chuỗi ghép tên đăng nhập, dấu phân cách `LEODUY` và mật khẩu. Đây là định dạng có thể đảo ngược, không phải password hash. `actions/doimatkhau_xuly.php` và `frames/themnguoidungxuly.php` sử dụng cùng định dạng. Tài liệu chỉ ghi quy ước, không đưa giá trị tài khoản thực tế.

`dangxuat_xuly.php` đặt hai session đăng nhập thành chuỗi rỗng; không có lời gọi `session_destroy()` trong file này. Đăng nhập thành công sẽ đổi mã session bằng `session_regenerate_id(true)`. Sai tên hoặc sai mật khẩu đều trả cùng một thông báo.

### 6.2. Hai họ tên session

| Họ session | Các khóa | Nơi dùng |
| --- | --- | --- |
| Giao diện đăng nhập hiện tại | `manguoidung_pkdk`, `tennguoidung_pkdk` | Đăng nhập, menu, thông tin người thực hiện siêu âm/nội soi/X-quang. |
| Tên từ hệ thống cũ | `MaNguoiDung_TYT8051913`, `TenNguoiDung_TYT8051913` | Một số action mới/cũ và ghi log trong `oppinc`. |

Không thấy phép đồng bộ hai họ session trong luồng đăng nhập đọc được. Không tự giả định biến `$mand` hoặc thông tin ghi log luôn có người dùng đúng. Việc gọi `session_start()` cũng không đồng nghĩa endpoint đã kiểm tra quyền truy cập.

### 6.3. Giao thức AJAX thực tế

Đây là giao thức riêng theo từng file, chưa có chuẩn phản hồi chung:

| Loại endpoint | Phản hồi thường gặp |
| --- | --- |
| Màn hình/danh sách trong `frames/` | HTML có thể kèm `<script>` và CSS. |
| `*_json.php` | Object hoặc array JSON; một số có `[]` khi thiếu đầu vào. |
| Thêm/cập nhật | `TRUE`, `true`, mã bản ghi, object JSON hoặc thông báo lỗi. |
| Xóa | Có endpoint trả chuỗi rỗng khi thành công. |
| Đăng nhập | Chuỗi rỗng khi thành công, thông báo khi thất bại. |
| Lỗi ghi dữ liệu | `ERROR`, `ERROR_ADD`, `ERROR_UPDATE`, `FALSE` hoặc thông báo tự do. |

Không dựa vào hậu tố `_json` để kết luận request chỉ đọc: khi tìm thấy chi tiết đơn mẫu, `actions/donthuoc_mau_chitiet_json.php` xóa các dòng thuốc hiện có của hồ sơ rồi thêm các dòng thuốc mẫu. Các chỗ jQuery dùng `dateType` là lỗi chính tả so với tùy chọn `dataType`; một số nơi xử lý text và tự parse JSON. Trước khi sửa phản hồi, phải tìm tất cả caller và điều kiện so sánh chuỗi.

## 7. Hai tầng truy cập dữ liệu

### 7.1. Lớp truy vấn cũ

Luồng thông dụng:

```text
frames hoặc actions
  -> lớp nghiệp vụ / oppinc
  -> dataservice::ExecuteQuery() hoặc ExecuteNonQuery()
  -> database
```

`dataservice.php` là source đọc được từ 29/12/2026 (thay bản Zend Guard, các số liệu kiểm kê ở mục 1 là của ngày khảo sát), dùng extension `mysql_*` nên không chạy trên PHP 7 trở lên. File tự gọi `session_start()` khi được nạp nếu chưa có session. `ExecuteQuery`, `ExecuteNonQuery`, `ExecuteQueryFull`, `ExecuteScalar` yêu cầu `$_SESSION['manguoidung_pkdk']` khác rỗng; nếu không, request dừng với nội dung `Vui lòng đăng nhập lại!`, kể cả ở endpoint JSON. Truy vấn trước đăng nhập chỉ đi qua `GetUserForLogin()`; `ExecuteQueryNguoiDung()` không kiểm tra session, không dùng cho nghiệp vụ khác. Lỗi SQL ghi vào `log/error/show_sql_error_dd_mm_yyyy.txt`.

`dataserviceLog.php`, `dataserviceQLBA.php` vẫn mã hóa. Không đủ bằng chứng đọc tĩnh để khẳng định nội bộ kết nối của hai file đó dùng API PHP nào hoặc có transaction/escaping như thế nào.

`classes/oppinc.php` là lớp CRUD tổng quát đọc được:

| Phương thức | Vai trò |
| --- | --- |
| `Set_tableName`, `Set_tableNameKey`, `Set_tableKey` | Chọn bảng, cột khóa và tiền tố sinh mã. |
| `Set_Field`, `Set_ColumnKey` | Tập hợp giá trị ghi và điều kiện. |
| `Add()` | Nếu khóa rỗng thì gọi `LayID`; ghép câu `INSERT` rồi gọi `ExecuteNonQuery`. |
| `Update()` | Ghép `UPDATE`; có nhánh dùng khóa chính và nhánh dùng tập điều kiện. |
| `Del()` | Ghép `DELETE` theo khóa và điều kiện đã gán. |
| `LoadList()`, `LoadListLimit()` | Ghép `SELECT`, điều kiện và phân trang. |
| `CallStoredProcedure()` | Có hỗ trợ gọi stored procedure; database khảo sát không thấy routine nào được tài khoản hiện tại nhìn thấy. |
| `Exception()` | Ghi `../log/error/leo_error.txt`, tham chiếu họ session TYT. |

Một số nhánh `Update()` và điều kiện trong lớp bỏ qua giá trị so sánh bằng chuỗi rỗng. Với PHP 5.4 có ép kiểu lỏng, cần kiểm tra riêng cả `''`, `0`, `'0'`, `null` trước khi dùng lớp này để xóa nội dung hoặc ghi trạng thái bằng 0. Các hàm hậu tố `_Show` và một số nhánh khác còn `echo` SQL, có thể ảnh hưởng phản hồi AJAX nếu được gọi.

Các lớp nghiệp vụ như `benhnhan`, `pk_hoso`, `donthuoc`, `pk_sieuam`, `baocaothongke` thường chứa field, getter/setter và các hàm `LayDanhSach*()`. Logic SQL được ghép bằng chuỗi ngay trong lớp; không có lớp repository/service tách biệt thống nhất.

### 7.2. Eloquent chép trực tiếp

`classes/qvLinqDatabase.php` tạo Capsule, cấu hình MySQL bằng `SystemConfig`, gắn event dispatcher, gọi `setAsGlobal()` và `bootEloquent()`. Lớp nền `Models` kế thừa Eloquent, đặt `$guarded = []`, `$dates = []`, `$timestamps = false`.

`classes/qvDataLaravels.php` nạp lớp trên, khởi tạo kết nối và khai báo các model. Các model `pk_*` đang được tham chiếu trực tiếp trong luồng phòng khám gồm:

| Lớp | Bảng | Khóa được model khai báo |
| --- | --- | --- |
| `pkDmdichvu` | `pk_dmdichvu` | `id` |
| `pkDichvu` | `pk_dichvu` | `id` |
| `pkbenhnhan` | `pk_benhnhan` | `id` |
| `pkgotat` | `pk_gotat` | `id` |
| `pkphieukhamphusan` | `pk_phieukhamphusan` | `id` |
| `pkphieukhamphusanmau` | `pk_phieukhamphusan_mau` | `id` |
| `dyamicTable` | Gán động bằng `setTable()` nếu được dùng | Kế thừa mặc định |

Tên lớp `dyamicTable` được viết như source, không tự sửa thành `dynamicTable` khi chỉ tham chiếu.

File này còn chứa nhiều model `tyt*` từ hệ thống khác. Phần lớn bảng `tyt_*` được khai báo trong đó không tồn tại trong database khảo sát; bảng TYT thấy trong database là `tyt_luuid`. Không kết luận các model đó là chức năng hoạt động của phòng khám hiện tại chỉ vì có khai báo lớp.

Khóa `id` mà model sử dụng có thể khác PRIMARY KEY thực tế, ví dụ PRIMARY KEY của `pk_benhnhan` là `mabn`, của `pk_gotat` là `code`, của phiếu phụ sản là `mahs`. Phải kiểm tra cả model lẫn schema trước khi sửa `find()`, `save()`, `update()` hoặc quan hệ.

## 8. Bản đồ module nghiệp vụ

| Nghiệp vụ | Màn hình / danh sách chính | Xử lý / lớp chính |
| --- | --- | --- |
| Tìm kiếm, tiếp nhận bệnh nhân | `fr_timkiembenhnhan.php`, `dsBenhNhan.php` | `benhnhan_capnhat.php`, `benhnhan_json.php`, `benhnhan_xuly.php` [Zend], lớp `benhnhan`. |
| Khám bệnh, hồ sơ | `fr_khambenh.php`, `dsHoSo.php`, `fr_lichsukham.php` | `hoso_capnhat.php`, `pk_hoso_json.php` [Zend], `pk_hoso_xoa.php` [Zend], lớp `pk_hoso`. |
| Kê đơn | Nội dung trong `fr_khambenh.php`, `dsDonThuoc.php`, `fr_kedonthuoc.php` | `donthuoc_capnhat.php`, các action xóa [Zend], lớp `donthuoc`. |
| Đơn thuốc mẫu | `fr_donthuoc_mau.php` [Zend], `fr_donthuoc_mau_themmoi.php`, các danh sách mẫu [Zend] | `donthuoc_mau*`, `donthuocmau_json.php`, lớp `donthuoc_mau`, `donthuoc_mau_chitiet`. |
| Dịch vụ và tiền phát sinh | `fr_dmdichvu.php`, `dsDichVu.php`, `dsDichVuChon.php`, nội dung trong `fr_khambenh.php` | `dmdichvu_*`, `dichvu_*`, model `pkDmdichvu`, `pkDichvu`. |
| Khám thai/phụ khoa/hiếm muộn | `fr_phieukhamthai.php`, các form trong `fr_khambenh.php` | `hoso_capnhat_phieukham.php`, `hoso_capnhat_phieukham_mau.php`, `loaphieukham_chitiet.php`, model phiếu phụ sản. |
| Khám nam khoa | `fr_phieukhamnamkhoa.php`, tab trong `fr_kedonthuoc.php`, `js/phieukham_namkhoa.js` | Hai action phiếu hiện có chuyển nhánh `khamnamkhoa` tới `actions/phieukham_namkhoa.php`; lớp `pk_namkhoa`, bản in `phieukhamnamkhoa_Inketqua_leo.php`. |
| Mẫu phiếu khám | Form mẫu trong `fr_khambenh.php` | `Laydsmau.php`, `Laylistmau.php`, `phieukham_mau_json.php`, `xoaformmau.php`. |
| Siêu âm | `fr_sieuam.php`, `dsLichSuSieuAm.php`, `fr_lichsusieuam.php` | `pk_sieuam_capnhat.php`, `pk_phieusieuam_*`, lớp `pk_sieuam`. |
| Nội soi | `fr_noisoi.php`, `dsLichSuNoiSoi.php`, `fr_lichsunoisoi.php` | `pk_noisoi_capnhat.php`, `pk_phieunoisoi_*`, lớp `pk_noisoi`. |
| X-quang | `fr_xquang.php`, `dsLichSuXquang.php`, `fr_lichsuxquang.php` | `pk_xquang_capnhat.php`, `pk_phieuxquang_*`, lớp `pk_xquang`. |
| Mẫu vùng khảo sát | Các file `fr_vungkhaosat*`, `dsVungkhaosat*` | `vungkhaosat*_xuly.php`, `vungkhaosat*_xoa.php`, `laymota_vks*.php`, các lớp tương ứng. |
| Thuốc, cách dùng, địa chỉ, gõ tắt | `fr_dmduoc.php`, `fr_dmcachdungthuoc.php`, một số màn hình [Zend] | Các nhóm action `dmthuoc_*`, `dmcachdungthuoc_*`, `dmdiachi_*`, `gotat_*`. |
| Báo cáo | Các cặp `fr_baocaothongke_*` / `dsbaocaothongke_*` | `baocaothongke.php`: lượt khám, siêu âm, nội soi, X-quang, sử dụng thuốc. |
| Người dùng | `fr_themnguoidung.php`, `dsuser.php`, `fr_doimatkhau.php` | `themnguoidungxuly.php`, `doimatkhau_xuly.php`, các lớp `nguoidung`, `pk_nguoidung`. |
| Thông tin phòng khám | `fr_thongtinphongkham.php` [Zend] | `thongtinphongkham_*` [Zend], lớp `thongtinphongkham`. |

Các đường dẫn màn hình trong bảng trên nằm dưới `frames/`; các action thường nằm dưới `actions/`, trừ `frames/themnguoidungxuly.php`.

## 9. Các luồng dữ liệu cần giữ đúng

### 9.1. Bệnh nhân và hồ sơ khám

1. `index.php` tải `fr_timkiembenhnhan.php`; màn hình này gọi danh sách, autocomplete địa chỉ và các action bệnh nhân.
2. `benhnhan_capnhat.php` dùng `_mabn` rỗng để thêm mới, chuyển họ tên thành chữ hoa, kiểm tra trùng qua lớp `benhnhan`, rồi ghi bằng `oppinc`.
3. Trong nhánh cập nhật của cùng action, `_mabn` lại được dùng làm **`pk_benhnhan.id`**, không phải cột mã `pk_benhnhan.mabn`.
4. Khi mở khám, `fr_khambenh.php` tập hợp thông tin bệnh nhân, hồ sơ, đơn thuốc, dịch vụ và phiếu khám chuyên biệt.
5. `hoso_capnhat.php` sinh mã `HS` khi tạo hồ sơ; sau đó gọi `donthuoc::TaoBangDonThuoc()`.
6. Khi cập nhật hồ sơ, action còn cập nhật bệnh sử, tiền sử, dị ứng và hồ sơ gần nhất trên `pk_benhnhan`, tìm bằng `id`.

Việc cập nhật hồ sơ và cập nhật bệnh nhân là các thao tác riêng trong source đọc được; không thấy một transaction bao cả chuỗi trong action này. Không giả định các bước luôn thành công đồng thời.

Phiếu khám thai, phụ khoa và hiếm muộn dùng chung form `frames/fr_phieukhamthai.php` và action `actions/hoso_capnhat_phieukham.php`. Cột `pk_phieukhamphusan.loai` phân biệt `khamthai`, `khamphu`, `khamhiemmuon`; khóa `mahs` vẫn giữ một phiếu chuyên biệt cho mỗi hồ sơ. Các tab dùng chung dữ liệu đang nhập; lưu ở tab khác sẽ cập nhật loại phiếu của hồ sơ đó. Bảng mẫu `pk_phieukhamphusan_mau` được tái sử dụng cho cả ba loại, mẫu mới lưu loại của tab khám đang chọn; lấy mẫu không thay đổi tab hiện tại và vẫn dùng được mẫu cũ có `loai = thai`.

Luồng lưu phiếu chờ `hoso_capnhat.php` thành công rồi lưu nội dung phiếu; chỉ mở bản in sau khi action phiếu trả `true`. Lịch sử mở đúng tab theo loại phiếu đã lưu và hỗ trợ sửa/in lại hiếm muộn qua `frames/phieukhamhiemmuon_Inketqua_leo.php`. Mẫu in này sao chép bố cục phụ khoa, đổi tiêu đề thành **PHIẾU KHÁM HIẾM MUỘN** và chỉ đọc phiếu có `loai = khamhiemmuon`. Thay đổi này không cần DDL vì tái sử dụng các cột hiện có.

**Nam khoa (`loai = khamnamkhoa`)** dùng cùng bảng nhưng có form riêng, gồm tám ô Trái/Phải và các vùng văn bản, mã ICD, hướng xử trí. Các trường lý do khám, bệnh sử, sinh hiệu, chẩn đoán, lời dặn, ngày khám dùng vùng nhập chung phía trên. `benhsu_namkhoa` lưu bệnh sử riêng tại thời điểm khám, không lấy bệnh sử hiện tại từ bệnh nhân khi in lại.

- Trước khi dùng, chạy thủ công [20261130_001_them_cot_phieu_kham_nam_khoa.sql](scripts/sql/20261130_001_them_cot_phieu_kham_nam_khoa.sql) trong phpMyAdmin rồi triển khai/tải lại code. Script chỉ bổ sung 13 cột nullable còn thiếu; không đổi khóa, không tự chạy trong PHP. Đã đối chiếu metadata cục bộ MariaDB 12.3.2, **chưa áp dụng trên database ứng dụng**.
- `pk_namkhoa` dùng PDO theo `SystemConfig`, prepared statements và khóa `mahs` thật; không thay khóa `id` của model Eloquent dùng bởi luồng cũ. Nhánh lưu nam khoa kiểm tra session `manguoidung_pkdk`, mã hồ sơ, bệnh nhân, độ dài/kiểu dữ liệu và danh sách trường được ghi. Trong một transaction InnoDB, khóa hồ sơ và phiếu, chặn mọi phiếu đã có loại khác, rồi ghi phiếu và cập nhật hồ sơ. Ghi cả chuỗi rỗng để xóa nội dung tùy chọn. Không gọi action lưu hồ sơ cũ trước khi kiểm tra xung đột. Phiếu cũ và hồ sơ được giữ nguyên nếu xung đột; lỗi ghi cũng rollback cả hai phần.
- Nhánh `_loai = khamnamkhoa` của action lưu/đọc trả `{ok, ...}` dạng JSON; phản hồi lưu của thai/phụ khoa/hiếm muộn vẫn là text `true`/`ERROR_*`. Action đọc chi tiết hiện dùng prepared statements, yêu cầu session PKDK, giữ object dữ liệu và ngày `dd/mm/yyyy` cho caller cũ; không có dữ liệu hoặc lỗi trả `[]`. Khi tải nam khoa qua action đọc chung, `benhsu` trong JSON được gán từ `benhsu_namkhoa`.
- Tab nam khoa kiểm tra loại phiếu, hiển thị thông báo xung đột và khóa nút lưu khi đã có phiếu khác. Nút **In phiếu nam khoa** ở nhóm thao tác màn hình khám chỉ hiện sau khi lưu/nạp phiếu nam khoa. Trong lịch sử, tab Nam khoa luôn hiển thị như các tab khác; chỉ hiện icon in (`printv2.png`), chỉnh sửa (`compose.png`) và iframe bản in khi hồ sơ đã lưu `loai = khamnamkhoa`. Nếu chưa có phiếu này, tab hiện thông báo chưa có phiếu nam khoa đã lưu. Bản xem trước `in=0` ẩn toolbar in bên trong iframe để tránh lặp thao tác. Lưu/in dùng mã hồ sơ đã gửi trong request.
- **Mẫu nam khoa:** dòng **Form Mẫu**, nút lưu mẫu (+) và quản lý mẫu hiện trong cả tab Nam khoa. Chạy thêm [20261130_002_them_cot_mau_phieu_kham_nam_khoa.sql](scripts/sql/20261130_002_them_cot_mau_phieu_kham_nam_khoa.sql) để thêm 13 cột nullable vào `pk_phieukhamphusan_mau` (đã đối chiếu metadata MariaDB 12.3.2; agent chưa chạy trên database ứng dụng). SQL 001 dùng cho phiếu khám thật, SQL 002 dùng cho bảng mẫu; áp dụng các script còn thiếu theo thứ tự 001 rồi 002.
- Mẫu mới lưu `loai = khamnamkhoa`, mã riêng `MNK` + 24 ký tự hex trong cột `mahs VARCHAR(50)` của bảng mẫu. Không dùng mã hồ sơ bệnh nhân làm khóa mẫu. `hoso_capnhat_phieukham_mau.php` chuyển nhánh nam khoa tới helper JSON; `pk_namkhoa::luuMau()` nhận danh sách trường cho phép, lưu đủ Trái/Phải, bệnh sử, xét nghiệm, ICD, hướng xử trí, lý do khám, chẩn đoán, lời dặn và sinh hiệu. Mẫu không lưu ngày khám, ngày tái khám hoặc mã bác sĩ của hồ sơ.
- `Laydsmau.php`/`Laylistmau.php` lọc mẫu nam khoa riêng khi `_loai = khamnamkhoa`; các tab cũ vẫn dùng chung nhóm mẫu còn lại, kể cả `loai = thai` cũ và NULL. Đổi nhóm khám sẽ tải lại danh sách. Tên mẫu được escape trong HTML và lời gọi xóa; truy vấn danh sách/tìm kiếm/đọc/xóa dùng prepared statements và session PKDK. Nhánh lấy mẫu nam khoa trả `{ok, data}`; nhánh cũ giữ object JSON. Xóa mẫu giữ phản hồi rỗng khi thành công, rồi cập nhật cả danh sách quản lý và dropdown.
- Lấy mẫu nam khoa chỉ điền nội dung form, không ghi database, không thay `mahs`, ngày khám/tái khám, bác sĩ hay trạng thái đã lưu của phiếu. Người dùng bấm **Lưu** hoặc **Lưu và in** để áp dụng vào hồ sơ; kiểm tra xung đột loại phiếu vẫn có hiệu lực. Tên mẫu rỗng, thiếu schema mẫu hoặc sai nhóm mẫu có thông báo tương ứng.
- Bản in A4 đứng yêu cầu session, `mahs` hợp lệ và đúng loại trước khi render. JOIN theo `pk_hoso.mabn = pk_benhnhan.id`, phiếu theo `mahs`; mọi giá trị được escape và trường nhiều dòng được giữ xuống dòng. Bác sĩ lấy bằng `pk_hoso.mabs = pk_nguoidung.manguoidung`; chỉ dùng bác sĩ cấu hình khi mã phù hợp hoặc hồ sơ thiếu mã, nếu chưa ánh xạ được thì hiện mã bác sĩ đã lưu. Không dùng tên người đang đăng nhập để thay tên bác sĩ của hồ sơ cũ.
- Bản in đã đối chiếu ảnh mẫu nam khoa người dùng cung cấp: thông tin cơ sở/logo cấu hình bên trái, mã hồ sơ và **IDBN** bên phải; IDBN lấy từ `pk_benhnhan.id` (alias `idbn`), nằm dưới mã hồ sơ để tra cứu bệnh nhân. Tiêu đề giữa; khám nam hai bên T/P không kẻ khung, mục xét nghiệm riêng, ICD bên phải chẩn đoán và phần ngày/ký tên phía phải. Không sao chép tên cơ sở, dữ liệu bệnh nhân hoặc chữ ký trên ảnh vào source/fixture. Logo lấy từ `pk_thongtinphongkham.icon` nếu cấu hình có ảnh phù hợp.
- Chưa có URL tra cứu kết quả phù hợp trong cấu hình/source đọc được. QR ở mẫu cũ chỉ mã hóa ID bệnh nhân; bản in nam khoa không tạo QR.

Kiểm thử độc lập: `python scripts/tests/namkhoa_integration.py` tạo MariaDB tạm trên cổng loopback riêng, dùng PHP 5.4 và fixture giả, không đọc `lp-config.php` thật. Kiểm tra SQL chạy lặp, nhập/sửa/xóa nội dung, bệnh sử theo hồ sơ, xung đột, rollback, session, binding, escape bản in và các tab trên Edge headless. PDF/ảnh fixture lưu ở `.runtime/namkhoa-validation/`. Điều này không thay thế kiểm thử phiên đăng nhập trên IIS với schema nam khoa đã được người triển khai áp dụng.

### 9.2. Đơn thuốc được chia bảng theo tháng

Quy tắc từ source:

```php
$table = 'pk_donthuoc' . substr($mahs, 2, 2) . '20' . substr($mahs, 4, 2);
```

Ví dụ minh họa: đầu mã hồ sơ `HS1126...` dẫn đến bảng `pk_donthuoc112026`. Phần ngày/tháng trong mã là một hợp đồng ngầm giữa bộ sinh mã, lớp đơn thuốc, action kê đơn và báo cáo.

- `pk_donthuoc` là bảng cơ sở/mẫu; dữ liệu hồ sơ thường được đọc/ghi ở `pk_donthuocMMYYYY`.
- `TaoBangDonThuoc()` và `LayDanhSachKeDon()` có nhánh `CREATE TABLE ... LIKE pk_donthuoc`. Vì vậy ngay một phương thức có tên lấy danh sách cũng có thể tạo bảng.
- `donthuoc_capnhat.php` kiểm tra trùng thuốc theo `mathuoc + mahs` trong bảng tháng trước khi thêm.
- `donthuoc_mau_chitiet_json.php` cũng xác định bảng tháng; khi tìm được thuốc mẫu, action **xóa các dòng đơn hiện có theo `mahs` rồi ghi lại bằng các dòng thuốc mẫu**. Đây là thay thế đơn, không chỉ đọc mẫu hoặc thêm nối tiếp.
- Báo cáo sử dụng thuốc xây dựng danh sách tháng theo hồ sơ và ghép truy vấn vào các bảng tháng tương ứng.
- Các bảng tháng hiện có khác nhau về cột: một số bảng cũ chưa có `dongia`, `loai`, trong khi bảng cơ sở và các bảng mới có.

Thay đổi schema thuốc phải xem xét bảng cơ sở **và toàn bộ bảng tháng**. Sửa riêng `pk_donthuoc` không cập nhật cấu trúc của các bảng đã tạo trước đó. Không tự hợp nhất hoặc đổi tên bảng tháng khi chưa có kế hoạch chuyển dữ liệu.

### 9.3. Dịch vụ

`pk_dmdichvu` là danh mục; `pk_dichvu` là các dòng dịch vụ theo hồ sơ. `dichvu_capnhat.php` dùng Eloquent để tạo hoặc cập nhật; đầu vào POST được chuyển thẳng vào `create()`/`update()` sau xử lý `id`.

`dichvu_json.php` trả alias đáng chú ý: `id as dv_id` là ID dòng dịch vụ, còn `dichvu_id as id` là ID mục trong danh mục. Giữ đúng hai loại ID này ở JavaScript khi sửa chức năng chọn/xóa dịch vụ.

`dsDichVuChon.php` là partial được sử dụng trong ngữ cảnh có sẵn `$dsdata`; phần tự khởi tạo biến trong file đang được comment. Không coi mọi partial là endpoint độc lập có đủ bootstrap.

### 9.4. Chẩn đoán hình ảnh và XML

Siêu âm và nội soi có mã dùng `navigator.mediaDevices.getUserMedia`, phần tử video và canvas. Ảnh chụp từ canvas được chuyển thành data URL dạng WebP; file chọn từ máy được đọc bằng `FileReader`. Source X-quang có thao tác nạp ảnh và gallery, không đủ cơ sở khẳng định dùng cùng luồng camera.

Luồng lưu trữ:

```text
Ảnh từ camera/file trong trình duyệt
  -> data URL/base64
  -> frames/ghifile.php
  -> database_xml.php -> frames/uploads/<mã phiếu>.xml (tạm)
  -> dsAnhSieuAm / dsAnhNoiSoi / dsAnhXquang dựng gallery
  -> action lưu phiếu nhận _path_luuanhsa (các luồng hỗ trợ)
  -> database_xml_ketqua.php -> frames/ketqua/<mã phiếu>.xml (kết quả)
  -> trang lịch sử / trang in đọc XML kết quả
```

Trong XML, các ảnh được lưu dưới trường `base64code`. Các hàm `create_table`, `get_data`, `add_data`, `del_data`, `update_data` thao tác bằng DOMDocument; hai file XML helper khai báo trùng tên hàm và biến toàn cục `$folder`, nên không nạp cả hai vào cùng request một cách tùy tiện.

Các action `pk_sieuam_capnhat.php` và `pk_noisoi_capnhat.php` có nhánh lưu danh sách ảnh vào XML khi phiếu đã có mã. Luồng X-quang cần đọc riêng; không suy rộng rằng mọi action đều nhận `_path_luuanhsa`.

Các lớp ảnh có `XoaphieuSpam()` xóa phiếu `tinhtrang = 0` có `ngayinsert` trước ngày hiện tại. Thao tác tạo phiếu có thể gọi dọn các phiếu nháp cũ. Không chạy action tạo phiếu chỉ để thử kết nối database.

`frames/dowloadfile.php` nhận `img`, `tenhinh`, ghi ra `frames/downloads/<tên>.png`. Thư mục `downloads/` chưa có trong cây source khảo sát và chưa nằm trong danh sách cấp quyền ghi của script IIS hiện tại; cần xác minh trước khi dùng chức năng này.

### 9.5. In và QR

Các trang in dựng HTML bằng PHP rồi gọi plugin `.print()` của jQuery. Có mẫu đơn thuốc, chỉ định dịch vụ, siêu âm, nội soi, X-quang, khám thai, phụ khoa và hiếm muộn. Một số trang tạo QR PNG dưới `QRimg/` bằng `QRcode::png()`, với dữ liệu từ ID bệnh nhân ở luồng tương ứng.

Không thấy một dịch vụ PDF tập trung trong phần nghiệp vụ đọc được. Thư viện TCPDF có trong công cụ phpMyAdmin đi kèm không chứng minh ứng dụng phòng khám dùng nó để xuất phiếu.

## 10. Mô hình dữ liệu và các khóa

Metadata cục bộ: **55 bảng, 558 cột**, tất cả bảng quan sát được dùng InnoDB; **0 cột khóa ngoại được khai báo**, không thấy routine qua tài khoản hiện tại. Collation chủ yếu là `utf8mb3_unicode_ci`, một số bảng cấu hình dùng `utf8mb3_uca1400_ai_ci`; code kết nối Eloquent khai báo `utf8`/`utf8_unicode_ci`.

Các mũi tên dưới đây thể hiện quan hệ được code sử dụng hoặc suy ra từ tên trường và nơi đọc/ghi, **không phải ràng buộc FOREIGN KEY của database**:

```mermaid
flowchart LR
    BN[pk_benhnhan.id]
    HS[pk_hoso.mabn]
    RX[pk_donthuocMMYYYY.mahs]
    DV[pk_dichvu.mahs]
    OB[pk_phieukhamphusan.mahs]
    SA[pk_sieuam.mabn]
    NS[pk_noisoi.mabn]
    XQ[pk_xquang.mabn]
    BN -->|JOIN trong source| HS
    BN -->|JOIN trong source| SA
    BN -->|JOIN trong source| NS
    BN -->|JOIN trong source| XQ
    HS -->|pk_hoso.mahs| RX
    HS -->|pk_hoso.mahs| DV
    HS -->|pk_hoso.mahs| OB
```

| Nhóm | Bảng / khóa và ý nghĩa |
| --- | --- |
| Bệnh nhân | `pk_benhnhan`: PRIMARY KEY `mabn`; `id` tự tăng và có index nhưng không là PRIMARY KEY. Nhiều JOIN và tham số ứng dụng dùng `id`. |
| Hồ sơ | `pk_hoso`: PRIMARY KEY `mahs`; `mabn` thực tế được JOIN với `pk_benhnhan.id`; có ngày khám, chẩn đoán, sinh hiệu, tổng tiền và trạng thái. |
| Đơn thuốc | `pk_donthuoc` và các bảng tháng: PRIMARY KEY `madt`; `mahs` liên kết hồ sơ, `mathuoc` tham chiếu danh mục theo code. |
| Đơn mẫu | `pk_donthuoc_mau.madt`; chi tiết có PRIMARY KEY `madt_mau` và trường `madt` tham chiếu đơn mẫu. |
| Dịch vụ | `pk_dmdichvu.id`; `pk_dichvu.id`, trường `dichvu_id` và `mahs`. |
| Phiếu phụ sản | `pk_phieukhamphusan.mahs`; mẫu ở `pk_phieukhamphusan_mau.mahs`. Model Eloquent lại khai báo `id`. |
| Hình ảnh | `pk_sieuam.maphieusa`, `pk_noisoi.maphieuns`, `pk_xquang.maphieuxq`; cột ngày dùng tên `ngaysa` ở cả ba bảng. |
| Vùng khảo sát | Ba bảng `pk_vungkhaosat*` có PRIMARY KEY `mavks`; phiếu lưu `mavks`, mô tả và kết luận. |
| Người dùng | `pk_nguoidung.manguoidung`; cột `matkhau`, `tennguoidung`; schema khảo sát không có cột `mabs`. |
| Menu | `pk_menu.mamenu`, `menu_cha`, `link`, `danhmuc`, `vitri`, icon. |
| Phòng khám | `pk_thongtinphongkham.macoso`, thông tin đơn vị và bác sĩ. |
| Danh mục | `pk_dmthuoc`, `pk_dmcachdungthuoc`, `pk_dmdiachi`, `pk_gotat`, `pk_dmdantoc`. |
| Cấu hình ảnh | Tên bảng thực tế là **`pk_cauinhsieuam`**, **`pk_cauinhnoisoi`**; giữ nguyên lỗi chính tả khi truy vấn. |
| Sinh mã | `tyt_luuid` có `kitu`, `IDHT`, `thang`, `nam`, `ghichu`. Vai trò liên quan bộ sinh mã là suy luận theo cấu trúc; nội bộ `LayID` mã hóa chưa đọc được. |
| Liên kết IP | `pk_ip_lienket` được tham chiếu ở lớp thông tin phòng khám và màn hình tiếp nhận. |

Tránh JOIN bằng tên cột phỏng đoán. Đặc biệt không thay `bn.id = hs.mabn` thành `bn.mabn = hs.mabn` chỉ vì hai cột cùng tên `mabn`. Một số truy vấn lấy `hs.*, bn.*` hoặc `sa.*, bn.*`, có khả năng trùng tên cột; phải xem alias cụ thể như `idhs`, `idbn`, `idcode` ở caller.

## 11. Quy ước dữ liệu và giao diện

- Hầu hết input action cũ có tiền tố `_`: `_mahs`, `_mabn`, `_maphieusa`; các action Eloquent có thể dùng `id`, `mahs`, `tendichvu` không có tiền tố.
- `_maphieusa` được dùng cả khi đọc/xóa phiếu nội soi và X-quang trong một số endpoint, dù cột khóa thực tế là `maphieuns` hoặc `maphieuxq`. Giữ hợp đồng request theo caller.
- Giá trị rỗng thường quyết định thêm mới hay cập nhật. Không coi `_loai_sql` luôn là tham số điều khiển thực tế vì nhiều nơi có nhận nhưng logic chính dựa vào mã rỗng.
- Các ngày giờ SQL chủ yếu là `datetime`, còn `pk_benhnhan.ngaysinh` là `varchar(20)`. Giao diện thường dùng `dd/mm/yyyy`, nhưng hàm `doingaybang4()` được định nghĩa lại theo từng file với đầu vào khác nhau.
- Có nơi dùng ngày giả `0000-00-00`; việc bật SQL strict mode hoặc đổi phiên bản database có thể làm thay đổi hành vi lưu.
- Tiền trong schema hiện tại thường là `decimal(20,0)`. JavaScript có định dạng tiền riêng, nên cần phân biệt chuỗi hiển thị và số gửi đi.
- `tinhtrang` có ý nghĩa theo từng module. Báo cáo hồ sơ thường lọc `1`; phiếu hình ảnh có luồng nháp `0` và cập nhật thành `1`. Không áp một enum mới cho tất cả bảng.
- Nội dung CKEditor có HTML; một số field được `addslashes()` trước khi ghép SQL. Tránh vừa escape ở nhiều tầng vừa làm hỏng HTML/JSON.
- Có file bị lỗi encoding ngay trong source. Không chuyển encoding hàng loạt, đặc biệt không đọc/ghi lại file Zend Guard như text.
- Một số partial chứa JavaScript và selector/ID dùng chung. Tải lại fragment hoặc dialog có thể đăng ký thêm event handler; cần kiểm tra thao tác lặp khi sửa UI.

## 12. Những giới hạn và vấn đề đã thấy trong source

Đây là các điểm cần biết khi phân tích tác động; lần lập tài liệu này không tự sửa hành vi ứng dụng.

| Điểm quan sát | Bằng chứng / tác động |
| --- | --- |
| SQL ghép chuỗi từ đầu vào | `oppinc`, `doimatkhau_xuly.php` và nhiều lớp nghiệp vụ; luồng đăng nhập đã escape đầu vào. Không thấy prepared binding ở những đoạn đó; cần kiểm tra và cải thiện tại luồng được sửa. |
| Mật khẩu có thể giải mã | Đăng nhập, đổi mật khẩu và tạo người dùng cùng dùng base64. Không thay riêng một đầu luồng nếu chưa hỗ trợ chuyển đổi định dạng cũ. |
| Kiểm tra quyền chưa tập trung | `index.php` kiểm tra session để dựng UI, nhưng nhiều action đọc được không tự chặn request khi chưa đăng nhập. `dataservice` chặn truy vấn khi thiếu session PKDK; đường Eloquent/PDO không đi qua lớp chặn này, và chưa có phân quyền theo người dùng. Chưa kiểm chứng toàn bộ hành vi trong helper mã hóa. |
| Hai họ session không thống nhất | Một số thao tác đọc khóa TYT trong khi đăng nhập ghi khóa PKDK. Có thể làm thiếu người thực hiện hoặc thông tin log. |
| Model và PRIMARY KEY không khớp | Nhiều model Eloquent dùng `id`, còn schema dùng mã nghiệp vụ làm PRIMARY KEY. |
| Schema khác nhau giữa bảng thuốc tháng | Thấy trực tiếp qua metadata; sửa code ghi cột mới có thể lỗi với hồ sơ tháng cũ. |
| Chỉnh sửa trong thư viện chép tay | `DatabaseManager.php`, `Eloquent/Model.php`; thay vendor có thể xóa cấu hình riêng. |
| Phụ thuộc PHP không đồng nhất | Manifest của Support/VarDumper đòi PHP cao hơn runtime giải mã đang dùng. Chưa kiểm tra mọi đường chạy Eloquent. |
| Mass assignment Eloquent | `Models::$guarded = []`; `dichvu_capnhat.php` chuyển POST vào `create()`/`update()`. Cần giới hạn field khi sửa endpoint. |
| Đọc có thể kèm ghi | Hàm lấy đơn có thể tạo bảng; action tên `_json` có thể thêm thuốc; tạo phiếu có thể dọn nháp cũ. |
| File dữ liệu dùng tên từ request | `ghifile.php`, `dowloadfile.php` và helper XML ghép tên file. Cần kiểm tra định dạng tên, đường dẫn và quyền khi thay đổi luồng ảnh. |
| Mã tồn dư / lỗi khả nghi | `pk_hoso::ThongTinNguoiDung()` truy vấn `pk_nguoidung.mabs`, nhưng schema không có cột đó; `themnguoidungxuly.php` dùng `$mavks` chưa thấy được gán trong file. |

Không gọi các vấn đề khả nghi là lỗi đã tái hiện nếu chưa chạy đúng đường đi. Không suy ra toàn bộ mã mã hóa an toàn hoặc không an toàn chỉ từ lớp vỏ hiển thị thông báo Zend Guard.

## 13. Cấu hình IIS và vận hành cục bộ

Môi trường đã được cấu hình:

| Mục | Giá trị |
| --- | --- |
| Thư mục source | `D:\DuAn\bshong` |
| URL | `http://localhost:8085/` hoặc `http://127.0.0.1:8085/` |
| Site / application pool | `bshong` |
| Binding | Loopback IPv4 `127.0.0.1` và IPv6 `::1`, cổng 8085. |
| PHP CGI | `.runtime/php54/php-cgi.exe` |
| PHP INI | `.runtime/php54/php.ini` |
| Zend Loader | `.runtime/php54/ext/ZendLoader.dll` |
| Múi giờ PHP | `Asia/Ho_Chi_Minh` |
| Charset mặc định | UTF-8 |
| Session / upload tạm PHP | `.runtime/sessions/` |
| Log PHP | `.runtime/php-error.log` |
| Log IIS | `.runtime/iis-logs/` |
| Log nghiệp vụ | `log/error/`, gồm đường dẫn mà `oppinc` sử dụng. |

`web.config` khai báo `index.php` là default document và map `*.php` qua FastCgiModule. Cấu hình chặn truy cập HTTP vào các segment `.runtime`, `.git`, `scripts`.

`scripts/start-iis.ps1` cần PowerShell chạy bằng Administrator. Script kiểm tra runtime đã có, sao lưu cấu hình IIS, tạo/cập nhật site riêng, cấu hình FastCGI, cấp quyền và khởi động hoặc recycle application pool của dự án. Script **không tải và cài PHP/Zend Loader từ đầu**.

```powershell
# Chạy trong PowerShell Administrator, tại thư mục dự án.
powershell -ExecutionPolicy Bypass -File .\scripts\start-iis.ps1
```

Ứng dụng cần ghi được `log/error`, `QRimg`, `frames/uploads`. Các action ảnh còn ghi `frames/ketqua`, nên cũng cần bảo đảm quyền ghi thư mục này khi triển khai máy khác. Script hiện cấp quyền riêng cho các thư mục đầu tiên và thư mục runtime; không có bước cấp quyền riêng cho `frames/ketqua` hoặc `frames/downloads`.

Trong máy hiện tại, một số quyền được thừa kế từ thư mục cha, vì vậy không dùng việc ghi thành công trên máy này để khẳng định bộ ACL tối thiểu đã đủ cho máy khác.

`lp-config.php` cung cấp `SystemConfig` với server, database, username, password và title; file thực tế được Git bỏ qua. Chỉ dùng `lp-config.example.php` làm mẫu cấu trúc. Không ghi thông tin kết nối thật vào tài liệu, prompt, log công khai hay source commit.

`web.config` và `.runtime/` được Git bỏ qua vì là cấu hình IIS/runtime cục bộ. Clone repository sang máy khác cần chuẩn bị file `web.config` và runtime trước khi chạy `scripts/start-iis.ps1`. `web.config` và `php.ini` cục bộ có đường dẫn tuyệt đối: script có cập nhật PHP handler theo thư mục source, nhưng các đường dẫn trong `php.ini` vẫn cần kiểm tra khi đổi vị trí.

## 14. Cách AI tra cứu và thay đổi code

### 14.1. Đi từ yêu cầu đến đúng nhóm file

| Yêu cầu thường gặp | Bắt đầu đọc | Theo tiếp |
| --- | --- | --- |
| Thêm trường bệnh nhân | `frames/fr_timkiembenhnhan.php` | Action lưu/đọc, lớp `benhnhan`, schema `pk_benhnhan`, phần hiển thị/in liên quan. |
| Sửa quy trình khám | `frames/fr_khambenh.php` | `hoso_capnhat.php`, lớp `pk_hoso`, phiếu phụ sản, các trang in. |
| Sửa kê đơn/giá thuốc | `classes/donthuoc.php` | `donthuoc_capnhat.php`, bảng tháng, mẫu đơn, báo cáo và trang in. |
| Sửa dịch vụ | `frames/fr_dmdichvu.php`, phần dịch vụ của `fr_khambenh.php` | `dmdichvu_*`, `dichvu_*`, model Eloquent và alias ID. |
| Sửa ảnh/video | `frames/fr_sieuam.php` hoặc `fr_noisoi.php` | `ghifile.php`, helper XML, action lưu phiếu, gallery/lịch sử/trang in. |
| Sửa mẫu in | File `In_*` hoặc `*_Inketqua_leo.php` | Lớp lấy dữ liệu, helper chung mã hóa, QR và stylesheet/print plugin. |
| Sửa báo cáo | Cặp `fr_baocaothongke_*`, `dsbaocaothongke_*` | `classes/baocaothongke.php`, bảng thuốc tháng nếu báo cáo sử dụng thuốc. |
| Lỗi 500 hoặc trang trắng | `.runtime/php-error.log`, log IIS | PHP handler, Zend Loader, include/autoload, quyền ghi và tương thích thư viện. |

Tìm kiếm gợi ý từ thư mục gốc:

```powershell
rg -n --glob '*.php' 'hoso_capnhat|SaveHoSoMoi|pk_hoso' actions classes frames
rg -n --glob '*.php' 'TaoBangDonThuoc|pk_donthuoc|substr\(.*mahs' actions classes frames
rg -n --glob '*.php' 'MaNguoiDung_TYT8051913|manguoidung_pkdk' actions classes frames index.php
rg -n --glob '*.php' '_path_luuanhsa|base64code|getUserMedia' actions frames
```

`rg` thường bỏ qua phần nhị phân của file Zend Guard; không tìm thấy chuỗi bên trong file mã hóa không chứng minh hàm hoặc hành vi không tồn tại.

### 14.2. Nguyên tắc thay đổi dựa trên kiến trúc hiện tại

1. Đọc màn hình gửi request, endpoint nhận request, lớp dữ liệu và schema trước khi sửa field hoặc phản hồi.
2. Giữ tên file, input, kiểu phản hồi và cách caller diễn giải cho đến khi thay đồng thời mọi nơi gọi.
3. Phân biệt ID tự tăng, mã nghiệp vụ và alias trả về JSON; không đổi khóa theo phỏng đoán.
4. Với đơn thuốc, kiểm tra bảng tháng cũ/mới, thao tác mẫu và báo cáo; không chỉ kiểm tra bảng cơ sở.
5. Không chỉnh nội dung file Zend Guard bằng editor/formatter. Nếu thay một thành phần mã hóa bằng source mới, phải xác định giao diện được caller sử dụng và kiểm thử hành vi tương ứng.
6. Không đổi runtime PHP theo thói quen dự án mới. Khả năng giải mã Zend Guard và tương thích các thư viện chép tay là hai bài toán phải giải quyết cùng nhau.
7. Không chỉnh schema hoặc chạy endpoint ghi trên dữ liệu thật chỉ để đọc hiểu kiến trúc. Có các hàm đọc mang tác dụng phụ như đã nêu.
8. Không coi tài liệu này là tập luật nghiệp vụ hoàn chỉnh. Khi không xác minh được phần mã hóa, ghi rõ giả thuyết và tìm thêm bằng chứng từ caller, schema hoặc môi trường thử nghiệm.

### 14.3. Quy trình cập nhật cấu trúc database bằng SQL

Theo quy ước của dự án, **không dùng migration**. Mỗi thay đổi bảng, cột, index hoặc ràng buộc phải có một file `.sql` riêng trong [scripts/sql/](scripts/sql/README.md), lưu cùng phần code phụ thuộc vào thay đổi đó.

- Tên file theo mẫu `YYYYMMDD_NNN_mo_ta_thay_doi.sql`; chạy theo thứ tự ngày và số thứ tự. File đã dùng để triển khai được giữ nguyên; bản sửa tiếp đi trong file mới.
- Dùng [TEMPLATE.sql](scripts/sql/TEMPLATE.sql) để soạn file cập nhật. Đây là mẫu, không phải bản cập nhật cần chạy và không phải bản baseline của database.
- SQL phải copy trực tiếp vào tab **SQL** của phpMyAdmin sau khi người triển khai chọn đúng database; không phụ thuộc PHP, Artisan hoặc Composer. Ứng dụng không tự nạp hay chạy các file này.
- Ghi mục đích, phạm vi, file phụ thuộc, schema cần có trước khi chạy, phiên bản database hỗ trợ, các câu cập nhật, kiểm tra sau thay đổi và việc có thể chạy lại hay không.
- Đối chiếu cú pháp với MySQL/MariaDB của môi trường đích. Không mặc định `IF NOT EXISTS` hoặc transaction DDL có cùng hành vi trên mọi phiên bản.
- Với đơn thuốc, xem xét cả bảng cơ sở `pk_donthuoc` và các bảng `pk_donthuocMMYYYY` đã tồn tại; cấu trúc các bảng tháng cũ không tự cập nhật theo bảng cơ sở.
- Ghi chú hoàn tác riêng; không đặt lệnh hoàn tác đang hoạt động ở cuối file cập nhật vì người dùng sẽ copy chạy cả file. Không ghi thông tin kết nối hoặc dữ liệu bệnh nhân vào script.

Hướng dẫn thao tác chi tiết nằm trong [scripts/sql/README.md](scripts/sql/README.md). [Skill bshong-development](.agents/skills/bshong-development/SKILL.md) ghi nhận quy trình này cho AI khi phát triển source. Tạo file SQL chỉ tạo ra bản thay đổi để triển khai, không chứng minh schema đã được áp dụng; khi cập nhật tài liệu phải phân biệt schema dự kiến và schema đã xác minh.

## 15. Mức kiểm tra hiện có

Các kiểm tra đã thực hiện trong phiên này và phiên cấu hình IIS ngay trước đó:

- Cả 139 file PHP nghiệp vụ đọc được trong phạm vi kiểm kê đều vượt qua `php -l` bằng PHP 5.4.45. Đây là kiểm tra cú pháp, không kiểm tra đúng nghiệp vụ.
- Helper mã hóa `function.php` được nạp thành công khi có Zend Guard Loader.
- `dataservice` bản mã hóa (trước 29/12/2026) thực hiện được truy vấn vô hại `SELECT 1`.
- Trang đăng nhập tại hai URL loopback trả HTTP 200 từ IIS 10, có session cookie và không hiển thị lỗi thiếu Zend Guard.
- CSS, JavaScript chính và ảnh nền trả HTTP 200.
- Request đăng nhập với tên ngẫu nhiên không tồn tại truy vấn database và trả thông báo đúng; chưa dùng tài khoản thực để kiểm tra toàn bộ màn hình sau đăng nhập.
- Request vào `.runtime/php54/php.ini`, `.git/config`, `scripts/start-iis.ps1` bị chặn với HTTP 404.
- Schema được đối chiếu chỉ qua metadata; không lấy bản ghi bệnh nhân hoặc mật khẩu.

Chưa có bằng chứng một bộ test tự động riêng của ứng dụng ở root. Các file PHPUnit dưới thư viện hoặc phpMyAdmin thuộc dependency, không chứng minh ứng dụng phòng khám được test. Chưa kiểm thử đầy đủ Eloquent, camera, in, lưu/xóa hồ sơ, dọn phiếu nháp, chuyển tháng, nâng cấp schema hoặc khôi phục dữ liệu.

## 16. Các câu hỏi còn mở

- Nội bộ kết nối, xử lý lỗi, transaction và escaping trong `dataserviceLog` và `dataserviceQLBA` mã hóa là gì?
- `LayID` bảo đảm sinh mã duy nhất và đồng thời như thế nào? Cấu trúc mã nào là hợp đồng chính thức?
- Ý nghĩa đầy đủ của mọi giá trị `tinhtrang` theo từng module là gì?
- Model TYT nào còn được sử dụng ngoài các nơi gọi đọc được? Có database hoặc cấu hình triển khai khác không?
- Bộ thư viện Illuminate/Symfony hiện chép tay đã được kiểm tra trên những luồng nào với PHP 5.4?
- Menu, quyền người dùng và cấu hình phiếu có dữ liệu khởi tạo hoặc bản xuất schema chính thức ở đâu? Dự án không dùng migration; `scripts/sql/` lưu các cập nhật thủ công từ khi quy ước được bổ sung, chưa phải lịch sử đầy đủ hay baseline của schema hiện có.
- Quy trình backup phải bao gồm những thư mục ảnh/XML nào và các bảng tháng nào? Mã hiện tại cho thấy database và filesystem cùng chứa dữ liệu nghiệp vụ.

## 17. Danh mục mã nguồn ứng dụng

Phụ lục dưới đây là chỉ mục của đủ 190 file PHP ứng dụng đã kiểm kê, không tính cấu hình bí mật. Ký hiệu **R** là source đọc được, **Z** là Zend Guard. Với **Z**, không suy ra tham số hoặc bảng chỉ từ tên file; hãy xem các nơi gọi ở phần kiến trúc.

### 17.1. File gốc

| File | Loại | Vai trò |
| --- | --- | --- |
| [dangnhap_xuly.php](dangnhap_xuly.php) | R | Nhận POST `_user`, `_pass`; xác thực bằng `dataservice`. |
| [dangxuat_xuly.php](dangxuat_xuly.php) | R | Đặt hai giá trị session đăng nhập thành rỗng. |
| [function.php](function.php) | Z | Helper dùng chung; thân mã mã hóa. |
| [function_v2.php](function_v2.php) | R | Tiện ích xuất base64, có nạp lớp `hashleo`; không phải bootstrap toàn ứng dụng. |
| [index.php](index.php) | R | Khung trang, form đăng nhập và tải nội dung sau đăng nhập. |
| [leo_ConverNumberToWord.php](leo_ConverNumberToWord.php) | Z | Tên gợi ý đổi số thành chữ; thân mã chưa đọc được. |
| [lp-config.example.php](lp-config.example.php) | R | Mẫu cấu trúc `SystemConfig`; không phải cấu hình đang dùng. |

### 17.2. Lớp ứng dụng

Getter/setter được lược bỏ ở cột phương thức để làm nổi bật thao tác nghiệp vụ. Bảng nêu dưới đây là tham chiếu tĩnh; các bảng được chọn động hoặc truy cập trong lớp mã hóa có thể không xuất hiện.

| File | Loại | Phương thức chính đọc được | Bảng được tham chiếu tĩnh |
| --- | --- | --- | --- |
| [classes/LayID.php](classes/LayID.php) | Z | — | — |
| [classes/baocaothongke.php](classes/baocaothongke.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayThongTinDonThuoc`, `Baocaokhambenh`, `Baocaokhambenh_demsoluong`, `thongkekhambenh`, `Baocaokhambenh_phantrang`, `thongkesudungthuoc_demsoluong`, `thongkesudungthuoc_Tongsoluong`, `Baocaosieuam_demsoluong`, `Baocaosieuam_phantrang`, `thongkesieuam`, `Baocaonoisoi_demsoluong`, `Baocaonoisoi_phantrang`, `Baocaoxquang_demsoluong`, `Baocaoxquang_phantrang`, `thongkenoisoi`, `thongkexquang` | `pk_benhnhan`, `pk_donthuoc`, `pk_hoso`, `pk_noisoi`, `pk_sieuam`, `pk_xquang` |
| [classes/benhnhan.php](classes/benhnhan.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDanhSach_Timkiem`, `LayDanhSachPhanTrang_Timkiem`, `LayThongTinBenhNhanTheoIDBN`, `LayThongTinBenhNhanTheoMaBN` | `pk_benhnhan` |
| [classes/dataservice.php](classes/dataservice.php) | R | `GetUserForLogin`, `ExecuteQuery`, `ExecuteNonQuery`, `ExecuteQueryFull`, `ExecuteScalar`, `ExecuteQueryNguoiDung`, `sqlQuote`, `QuoteSmart` | `pk_nguoidung` |
| [classes/dataserviceLog.php](classes/dataserviceLog.php) | Z | — | — |
| [classes/dataserviceQLBA.php](classes/dataserviceQLBA.php) | Z | — | — |
| [classes/dmcachdungthuoc.php](classes/dmcachdungthuoc.php) | Z | — | — |
| [classes/dmdiachi.php](classes/dmdiachi.php) | Z | — | — |
| [classes/dmthuoc.php](classes/dmthuoc.php) | Z | — | — |
| [classes/donthuoc.php](classes/donthuoc.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDanhSachKeDon`, `TaoBangDonThuoc`, `KiemTraThuocTonTaiTrongToa`, `LayDanhSach_Danhmuc`, `LayDanhSach_DanhmucPhanTrang`, `LayDanhSachDichVu` | `pk_dichvu`, `pk_donthuoc` |
| [classes/donthuoc_mau.php](classes/donthuoc_mau.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `DMDonMau` | `pk_donthuoc_mau` |
| [classes/donthuoc_mau_chitiet.php](classes/donthuoc_mau_chitiet.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDanhSachDonMau`, `LayDanhSachDonMau_json` | `pk_dmthuoc`, `pk_donthuoc_mau`, `pk_donthuoc_mau_chitiet` |
| [classes/gotat.php](classes/gotat.php) | Z | — | — |
| [classes/hashleo.php](classes/hashleo.php) | Z | — | — |
| [classes/layidbs.php](classes/layidbs.php) | Z | — | — |
| [classes/layiddb.php](classes/layiddb.php) | Z | — | — |
| [classes/menu.php](classes/menu.php) | Z | — | — |
| [classes/nguoidung.php](classes/nguoidung.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayThongTinDonThuoc`, `Baocaokhambenh`, `Baocaokhambenh_demsoluong`, `thongkekhambenh`, `Baocaokhambenh_phantrang`, `thongkesudungthuoc_demsoluong`, `thongkesudungthuoc_Tongsoluong`, `Baocaosieuam_demsoluong`, `Baocaosieuam_phantrang`, `thongkesieuam`, `Baocaonoisoi_demsoluong`, `Baocaonoisoi_phantrang`, `Baocaoxquang_demsoluong`, `Baocaoxquang_phantrang`, `thongkenoisoi`, `nguoidungdanhsach` | `pk_benhnhan`, `pk_donthuoc`, `pk_hoso`, `pk_nguoidung`, `pk_noisoi`, `pk_sieuam`, `pk_xquang` |
| [classes/oppinc.php](classes/oppinc.php) | R | `Add`, `Add_Show`, `Del`, `Update`, `Update_Show`, `LoadList`, `LoadListLimit`, `CallStoredProcedure`, `getStoredProcedure`, `Exception` | — |
| [classes/pk_hoso.php](classes/pk_hoso.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayThongTinDonThuoc`, `ThongTinNguoiDung` | `pk_benhnhan`, `pk_hoso`, `pk_nguoidung` |
| [classes/pk_nguoidung.php](classes/pk_nguoidung.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang` | `pk_nguoidung` |
| [classes/pk_noisoi.php](classes/pk_noisoi.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDaTa`, `LayDanhSachLichSu`, `XoaphieuSpam` | `pk_benhnhan`, `pk_noisoi`, `pk_vungkhaosatnoisoi` |
| [classes/pk_sieuam.php](classes/pk_sieuam.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDaTa`, `LayDanhSachLichSu`, `XoaphieuSpam` | `pk_benhnhan`, `pk_sieuam`, `pk_vungkhaosatsieuam` |
| [classes/pk_vungkhaosatnoisoi.php](classes/pk_vungkhaosatnoisoi.php) | R | `Them`, `Xoa`, `CapNhat`, `LayDanhSach`, `LayDanhSachJson`, `LayDanhSachPhanTrang`, `vitriupdate` | `pk_vungkhaosatnoisoi` |
| [classes/pk_vungkhaosatsieuam.php](classes/pk_vungkhaosatsieuam.php) | R | `Them`, `Xoa`, `CapNhat`, `LayDanhSach`, `LayDanhSachJson`, `LayDanhSachPhanTrang`, `vitriupdate` | `pk_vungkhaosatsieuam` |
| [classes/pk_vungkhaosatxquang.php](classes/pk_vungkhaosatxquang.php) | R | `Them`, `Xoa`, `CapNhat`, `LayDanhSach`, `LayDanhSachJson`, `LayDanhSachPhanTrang`, `vitriupdate` | `pk_vungkhaosatxquang` |
| [classes/pk_xquang.php](classes/pk_xquang.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDaTa`, `LayDanhSachLichSu`, `XoaphieuSpam` | `pk_benhnhan`, `pk_vungkhaosatxquang`, `pk_xquang` |
| [classes/qvDataLaravels.php](classes/qvDataLaravels.php) | R | `tytHoSo`, `tytQd917bhxh`, `tytPhieuKham`, `tytNhapvien`, `tytFilekemtheomau79as`, `tytNguoiin`, `tytBenhnhan`, `tytHoSos`, `tytloaidichvus`, `tytDmphongs`, `tytDmkhoa`, `tytPhanhes`, `getTenphanheConvertAttribute`, `getMotaConvertAttribute` | `pk_benhnhan`, `pk_dichvu`, `pk_dmdichvu`, `pk_gotat`, `pk_phieukhamphusan`, `pk_phieukhamphusan_mau`, `tyt_benhnhan`, `tyt_cauhinh_bangke`, `tyt_dmbenhvien_full`, `tyt_dmcongtybaohiem`, `tyt_dmkhoa`, `tyt_dmnhomdichvu`, `tyt_dmphong`, `tyt_filekemtheomau79a`, `tyt_filekemtheomau80a`, `tyt_hoso`, `tyt_nguoidung`, `tyt_nhapvien`, `tyt_phanhe`, `tyt_phieukham`, `tyt_qd917bhxh`, `tyt_tramyte` |
| [classes/qvLinqDatabase.php](classes/qvLinqDatabase.php) | R | `__construct`, `dd` | — |
| [classes/thongtinphongkham.php](classes/thongtinphongkham.php) | R | `LayDanhSach`, `LayDanhSachPhanTrang`, `LayDanhSachDanToc`, `LayDanhSachDanToc2`, `get_client_ip` | `pk_dmdantoc`, `pk_ip_lienket`, `pk_thongtinphongkham` |

### 17.3. Các action

Danh sách input là tên khóa GET/POST có thể trích trực tiếp từ source đọc được, không phải bản hợp đồng đã kiểm thử. Đầu vào lồng nhau, field chuyển nguyên qua `$_POST` hoặc tham số bên trong file mã hóa phải kiểm tra thêm ở caller. Khi bảng để `—`, không suy ra endpoint không truy cập database.

| Endpoint | Loại | Input trực tiếp | Lớp / bảng liên quan |
| --- | --- | --- | --- |
| [actions/Laydsmau.php](actions/Laydsmau.php) | R | Không thấy khóa cố định | `dataservice`, `pk_phieukhamphusan_mau` |
| [actions/Laylistmau.php](actions/Laylistmau.php) | R | POST: `_tenmau` | `dataservice`, `pk_phieukhamphusan_mau` |
| [actions/Laymacode.php](actions/Laymacode.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/benhnhan_capnhat.php](actions/benhnhan_capnhat.php) | R | POST: `_cccd`, `_diachi`, `_diungvoithuoc`, `_gioitinh`, `_hotenbn`, `_loai_sql`, `_mabn`, `_mahsgannhat`, `_ngaysinh`, `_sodienthoai`, `_tiensubenh` | `benhnhan`, `oppinc`, `pk_benhnhan` |
| [actions/benhnhan_json.php](actions/benhnhan_json.php) | R | POST: `_id` | `benhnhan`; `pkgotat` → `pk_gotat` |
| [actions/benhnhan_xoa.php](actions/benhnhan_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/benhnhan_xuly.php](actions/benhnhan_xuly.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/cauhinhnoisoi_xuly.php](actions/cauhinhnoisoi_xuly.php) | R | POST: `macauhinh`, `phangiai` | `dataservice`, `pk_cauinhnoisoi` |
| [actions/cauhinhsieuam_xuly.php](actions/cauhinhsieuam_xuly.php) | R | POST: `macauhinh`, `phangiai` | `dataservice`, `pk_cauinhsieuam` |
| [actions/dichvu_capnhat.php](actions/dichvu_capnhat.php) | R | POST: `id`; dùng thêm các field trong POST nguyên bản | `pkDichvu` → `pk_dichvu` |
| [actions/dichvu_json.php](actions/dichvu_json.php) | R | POST: `mahs` | `pkDichvu` → `pk_dichvu` |
| [actions/dichvu_xoa.php](actions/dichvu_xoa.php) | R | POST: `id` | `pkDichvu` → `pk_dichvu` |
| [actions/dmcachdungthuoc_auto.php](actions/dmcachdungthuoc_auto.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmcachdungthuoc_capnhat.php](actions/dmcachdungthuoc_capnhat.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmcachdungthuoc_json.php](actions/dmcachdungthuoc_json.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmcachdungthuoc_xoa.php](actions/dmcachdungthuoc_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmdiachi_auto.php](actions/dmdiachi_auto.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmdiachi_capnhat.php](actions/dmdiachi_capnhat.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmdiachi_xoa.php](actions/dmdiachi_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/dmdichvu_capnhat.php](actions/dmdichvu_capnhat.php) | R | POST: `id`; dùng thêm các field trong POST nguyên bản | `pkDmdichvu` → `pk_dmdichvu` |
| [actions/dmdichvu_json.php](actions/dmdichvu_json.php) | R | POST: `_id` | `pkDmdichvu` → `pk_dmdichvu` |
| [actions/dmdichvu_xoa.php](actions/dmdichvu_xoa.php) | R | POST: `_id` | `pkDmdichvu` → `pk_dmdichvu` |
| [actions/dmthuoc_auto.php](actions/dmthuoc_auto.php) | R | GET: `term` | `dmthuoc` |
| [actions/dmthuoc_capnhat.php](actions/dmthuoc_capnhat.php) | R | POST: `_dongia`, `_donvi`, `_hamluong`, `_loai_sql`, `_mathuoc`, `_tengoc`, `_tenthuoc` | `oppinc`, `pk_dmthuoc` |
| [actions/dmthuoc_json.php](actions/dmthuoc_json.php) | R | POST: `_mathuoc` | `oppinc`, `pk_dmthuoc` |
| [actions/dmthuoc_xoa.php](actions/dmthuoc_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/doimatkhau_xuly.php](actions/doimatkhau_xuly.php) | R | POST: `_pass_new`, `_pass_new_v1`, `_pass_old`, `_user` | `dataservice`, `pk_nguoidung` |
| [actions/donthuoc_capnhat.php](actions/donthuoc_capnhat.php) | R | POST: `_cachdung`, `_dongia`, `_donvi`, `_loai_sql`, `_mabs`, `_madt`, `_mahs`, `_mathuoc`, `_soluong`, `_tenthuoc` | `donthuoc`, `oppinc`, `pk_donthuoc` |
| [actions/donthuoc_mau_capnhat.php](actions/donthuoc_mau_capnhat.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/donthuoc_mau_chitiet_capnhat.php](actions/donthuoc_mau_chitiet_capnhat.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/donthuoc_mau_chitiet_json.php](actions/donthuoc_mau_chitiet_json.php) | R | POST: `_mabs`, `_madt_mau`, `_mahs` | `donthuoc_mau_chitiet`, `oppinc`, `pk_donthuoc` |
| [actions/donthuoc_mau_chitiet_xoa.php](actions/donthuoc_mau_chitiet_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/donthuoc_mau_xoa.php](actions/donthuoc_mau_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/donthuoc_xoa.php](actions/donthuoc_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/donthuoc_xoatoanbo.php](actions/donthuoc_xoatoanbo.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/donthuocmau_json.php](actions/donthuocmau_json.php) | R | Không thấy khóa cố định | `donthuoc_mau` |
| [actions/gotat_auto.php](actions/gotat_auto.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/gotat_capnhat.php](actions/gotat_capnhat.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/gotat_xoa.php](actions/gotat_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/hoso_capnhat.php](actions/hoso_capnhat.php) | R | POST: `_benhsu`, `_bmi`, `_cannang`, `_chandoan`, `_chieucao`, `_diungvoithuoc`, `_huyetap`, `_loai_sql`, `_loidan`, `_lydokham`, `_mabn`, `_mabs`, `_mach`, `_mahs`, `_ngaykham`, `_ngaytaikham`, `_nhietdo`, `_nhiptho`, `_songayuong`, `_tiensubanthan`, `_tiensubenh`, `_tiensugiadinh`, `_tinhtrang`, `_tongtien` | `LayID`, `donthuoc`, `oppinc`, `pk_benhnhan`, `pk_hoso` |
| [actions/hoso_capnhat_phieukham.php](actions/hoso_capnhat_phieukham.php) | R | POST: `_amdao`, `_amho`, `_becaotucung`, `_bung`, `_chidinh`, `_chieucaotucung`, `_cogo`, `_cotucung`, `_dando`, `_huongxutri`, `_khamphukhac`, `_khamtoanthan`, `_khungchau`, `_loai`, `_mahs`, `_ngaydusanh`, `_ngoithai`, `_oi`, `_phanphu`, `_phoi`, `_taikham`, `_tim`, `_timthai1`, `_timthai2`, `_toathuoc`, `_tongkhamkhac`, `_tongtrang`, `_tucung`, `_tuicung`, `_tuoithai`, `_yeutonguyco` | `oppinc`, `pk_phieukhamphusan` |
| [actions/hoso_capnhat_phieukham_mau.php](actions/hoso_capnhat_phieukham_mau.php) | R | POST: `_amdao`, `_amho`, `_becaotucung`, `_benhsu`, `_bmi`, `_bung`, `_cannang`, `_chandoan`, `_chidinh`, `_chieucao`, `_chieucaotucung`, `_cogo`, `_cotucung`, `_dando`, `_diungvoithuoc`, `_huongxutri`, `_huyetap`, `_khamphukhac`, `_khamtoanthan`, `_khungchau`, `_loai`, `_loai_sql`, `_loidan`, `_lydokham`, `_mabn`, `_mabs`, `_mach`, `_ngaydusanh`, `_ngaykham`, `_ngaytaikham`, `_ngoithai`, `_nhietdo`, `_nhiptho`, `_oi`, `_phanphu`, `_phoi`, `_songayuong`, `_taikham`, `_tenmau`, `_tiensubanthan`, `_tiensubenh`, `_tiensugiadinh`, `_tim`, `_timthai1`, `_timthai2`, `_tinhtrang`, `_toathuoc`, `_tongkhamkhac`, `_tongtrang`, `_tucung`, `_tuicung`, `_tuoithai`, `_yeutonguyco` | `oppinc`, `pk_phieukhamphusan_mau` |
| [actions/hoso_json.php](actions/hoso_json.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/laycauhinhsieuam_json.php](actions/laycauhinhsieuam_json.php) | R | Không thấy khóa cố định | `dataservice`, `pk_cauinhsieuam` |
| [actions/laymota_vks.php](actions/laymota_vks.php) | R | POST: `mavks` | `pk_vungkhaosatsieuam` |
| [actions/laymota_vksnoisoi.php](actions/laymota_vksnoisoi.php) | R | POST: `mavks` | `pk_vungkhaosatnoisoi` |
| [actions/laymota_vksxquang.php](actions/laymota_vksxquang.php) | R | POST: `mavks` | `pk_vungkhaosatxquang` |
| [actions/lichsu_laydonthuoc.php](actions/lichsu_laydonthuoc.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/loaphieukham_chitiet.php](actions/loaphieukham_chitiet.php) | R | POST: `_mahs` | `dataservice`, `pk_benhnhan`, `pk_hoso`, `pk_phieukhamphusan` |
| [actions/phieukham_mau_json.php](actions/phieukham_mau_json.php) | R | POST: `_mahs` | `pkphieukhamphusanmau` → `pk_phieukhamphusan_mau` |
| [actions/pk_hoso_json.php](actions/pk_hoso_json.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/pk_hoso_xoa.php](actions/pk_hoso_xoa.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/pk_noisoi_capnhat.php](actions/pk_noisoi_capnhat.php) | R | POST: `_ketluan`, `_loai_sql`, `_mabn`, `_manguoithuchien`, `_maphieuns`, `_mavks`, `_ngaysa`, `_nguoithuchien`, `_path_luuanhsa`, `_tenvungkhaosat`, `_tinhtrang`, `_vungmota` | `LayID`, `oppinc`, `pk_noisoi` |
| [actions/pk_phieunoisoi_json.php](actions/pk_phieunoisoi_json.php) | R | POST: `_maphieusa` | `oppinc`, `pk_noisoi` |
| [actions/pk_phieunoisoi_xoa.php](actions/pk_phieunoisoi_xoa.php) | R | POST: `_maphieusa` | `oppinc`, `pk_noisoi` |
| [actions/pk_phieusieuam_json.php](actions/pk_phieusieuam_json.php) | R | POST: `_maphieusa` | `oppinc`, `pk_sieuam` |
| [actions/pk_phieusieuam_xoa.php](actions/pk_phieusieuam_xoa.php) | R | POST: `_maphieusa` | `oppinc`, `pk_sieuam` |
| [actions/pk_phieuxquang_json.php](actions/pk_phieuxquang_json.php) | R | POST: `_maphieusa` | `oppinc`, `pk_xquang` |
| [actions/pk_phieuxquang_xoa.php](actions/pk_phieuxquang_xoa.php) | R | POST: `_maphieusa` | `oppinc`, `pk_xquang` |
| [actions/pk_sieuam_capnhat.php](actions/pk_sieuam_capnhat.php) | R | POST: `_ketluan`, `_loai_sql`, `_mabn`, `_manguoithuchien`, `_maphieusa`, `_mavks`, `_ngaysa`, `_nguoithuchien`, `_path_luuanhsa`, `_tenvungkhaosat`, `_tinhtrang`, `_vungmota` | `LayID`, `oppinc`, `pk_sieuam` |
| [actions/pk_xquang_capnhat.php](actions/pk_xquang_capnhat.php) | R | POST: `_ketluan`, `_loai_sql`, `_mabn`, `_manguoithuchien`, `_maphieuxq`, `_mavks`, `_ngaysa`, `_nguoithuchien`, `_tenvungkhaosat`, `_tinhtrang`, `_vungmota` | `LayID`, `oppinc`, `pk_xquang` |
| [actions/thongtinphongkham_capnhat.php](actions/thongtinphongkham_capnhat.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/thongtinphongkham_json.php](actions/thongtinphongkham_json.php) | Z | Chưa đọc được | Xem caller trong `frames/`. |
| [actions/vungkhaosatnoisoi_xoa.php](actions/vungkhaosatnoisoi_xoa.php) | R | POST: `_mavks` | `pk_vungkhaosatnoisoi` |
| [actions/vungkhaosatnoisoi_xuly.php](actions/vungkhaosatnoisoi_xuly.php) | R | POST: `_ketluan`, `_mavks`, `_motavks`, `_tenvks` | `LayID`, `oppinc`, `pk_vungkhaosatnoisoi` |
| [actions/vungkhaosatsieuam_xoa.php](actions/vungkhaosatsieuam_xoa.php) | R | POST: `_mavks` | `pk_vungkhaosatsieuam` |
| [actions/vungkhaosatsieuam_xuly.php](actions/vungkhaosatsieuam_xuly.php) | R | POST: `_ketluan`, `_mavks`, `_motavks`, `_tenvks` | `LayID`, `oppinc`, `pk_vungkhaosatsieuam` |
| [actions/vungkhaosatxquang_xoa.php](actions/vungkhaosatxquang_xoa.php) | R | POST: `_mavks` | `pk_vungkhaosatxquang` |
| [actions/vungkhaosatxquang_xuly.php](actions/vungkhaosatxquang_xuly.php) | R | POST: `_ketluan`, `_mavks`, `_motavks`, `_tenvks` | `LayID`, `oppinc`, `pk_vungkhaosatxquang` |
| [actions/xoaformmau.php](actions/xoaformmau.php) | R | POST: `_mahs` | `pkphieukhamphusanmau` → `pk_phieukhamphusan_mau` |

### 17.4. Màn hình, danh sách, helper và trang in

Với file Z, cột vai trò chỉ xác định theo tên và nơi gọi. Các lớp JavaScript như `RegExp`, `FileReader`, `Intl` không được liệt kê như lớp nghiệp vụ PHP.

| File | Loại | Vai trò | Lớp / bảng được tham chiếu trực tiếp |
| --- | --- | --- | --- |
| [frames/In_chidinhdichvu.php](frames/In_chidinhdichvu.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `donthuoc`, `pk_hoso`, `thongtinphongkham` |
| [frames/In_donthuoc.php](frames/In_donthuoc.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `donthuoc`, `pk_hoso`, `thongtinphongkham` |
| [frames/In_phieusieuam_khoA4ngang.php](frames/In_phieusieuam_khoA4ngang.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `hashleo`, `pk_sieuam`, `thongtinphongkham` |
| [frames/database_xml.php](frames/database_xml.php) | R | Helper lưu trữ XML; có các hàm trùng tên với helper XML còn lại. | — |
| [frames/database_xml_ketqua.php](frames/database_xml_ketqua.php) | R | Helper lưu trữ XML; có các hàm trùng tên với helper XML còn lại. | — |
| [frames/dowloadfile.php](frames/dowloadfile.php) | R | Nhận POST ảnh base64 và ghi file dưới downloads/. | — |
| [frames/dsAnhNoiSoi.php](frames/dsAnhNoiSoi.php) | R | Gallery ảnh đọc từ XML tạm. | — |
| [frames/dsAnhSieuAm.php](frames/dsAnhSieuAm.php) | R | Gallery ảnh đọc từ XML tạm. | — |
| [frames/dsAnhXquang.php](frames/dsAnhXquang.php) | R | Gallery ảnh đọc từ XML tạm. | — |
| [frames/dsBenhNhan.php](frames/dsBenhNhan.php) | R | Danh sách/partial theo module trong tên file. | `benhnhan` |
| [frames/dsCachDungThuoc.php](frames/dsCachDungThuoc.php) | Z | Danh sách/partial theo module trong tên file. | — |
| [frames/dsDichVu.php](frames/dsDichVu.php) | R | Danh sách/partial theo module trong tên file. | `pkDmdichvu (trực tiếp hoặc từ ngữ cảnh include)` |
| [frames/dsDichVuChon.php](frames/dsDichVuChon.php) | R | Danh sách/partial theo module trong tên file. | `pkDmdichvu (trực tiếp hoặc từ ngữ cảnh include)` |
| [frames/dsDonThuoc.php](frames/dsDonThuoc.php) | R | Danh sách/partial theo module trong tên file. | `donthuoc` |
| [frames/dsDonThuocMau.php](frames/dsDonThuocMau.php) | Z | Danh sách/partial theo module trong tên file. | — |
| [frames/dsDonThuocMau_Chitiet.php](frames/dsDonThuocMau_Chitiet.php) | Z | Danh sách/partial theo module trong tên file. | — |
| [frames/dsDuoc.php](frames/dsDuoc.php) | R | Danh sách/partial theo module trong tên file. | `dmthuoc` |
| [frames/dsHoSo.php](frames/dsHoSo.php) | R | Danh sách/partial theo module trong tên file. | `pk_hoso` |
| [frames/dsLichSuNoiSoi.php](frames/dsLichSuNoiSoi.php) | R | Danh sách/partial theo module trong tên file. | `pk_noisoi` |
| [frames/dsLichSuSieuAm.php](frames/dsLichSuSieuAm.php) | R | Danh sách/partial theo module trong tên file. | `pk_sieuam` |
| [frames/dsLichSuXquang.php](frames/dsLichSuXquang.php) | R | Danh sách/partial theo module trong tên file. | `pk_xquang` |
| [frames/dsVungkhaosatsieuam.php](frames/dsVungkhaosatsieuam.php) | R | Danh sách/partial theo module trong tên file. | `pk_vungkhaosatsieuam` |
| [frames/dsbaocaothongke_luotkham.php](frames/dsbaocaothongke_luotkham.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_luotnoisoi.php](frames/dsbaocaothongke_luotnoisoi.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_luotsieuam.php](frames/dsbaocaothongke_luotsieuam.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_luotxquang.php](frames/dsbaocaothongke_luotxquang.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_sudungthuoc.php](frames/dsbaocaothongke_sudungthuoc.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_thongkeluotkham.php](frames/dsbaocaothongke_thongkeluotkham.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_thongkeluotnoisoi.php](frames/dsbaocaothongke_thongkeluotnoisoi.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_thongkeluotsieuam.php](frames/dsbaocaothongke_thongkeluotsieuam.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsbaocaothongke_thongkeluotxquang.php](frames/dsbaocaothongke_thongkeluotxquang.php) | R | Fragment dữ liệu báo cáo/thống kê; một số nạp Highcharts. | `baocaothongke` |
| [frames/dsdiachi.php](frames/dsdiachi.php) | Z | Danh sách/partial theo module trong tên file. | — |
| [frames/dsgotat.php](frames/dsgotat.php) | Z | Danh sách/partial theo module trong tên file. | — |
| [frames/dsuser.php](frames/dsuser.php) | R | Danh sách/partial theo module trong tên file. | `nguoidung` |
| [frames/dsvungkhaosatnoisoi.php](frames/dsvungkhaosatnoisoi.php) | R | Danh sách/partial theo module trong tên file. | `pk_vungkhaosatnoisoi` |
| [frames/dsvungkhaosatxquang.php](frames/dsvungkhaosatxquang.php) | R | Danh sách/partial theo module trong tên file. | `pk_vungkhaosatxquang` |
| [frames/fr_baocaothongke_luotkham.php](frames/fr_baocaothongke_luotkham.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_luotnoisoi.php](frames/fr_baocaothongke_luotnoisoi.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_luotsieuam.php](frames/fr_baocaothongke_luotsieuam.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_luotxquang.php](frames/fr_baocaothongke_luotxquang.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_sudungthuoc.php](frames/fr_baocaothongke_sudungthuoc.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_thongkeluotkham.php](frames/fr_baocaothongke_thongkeluotkham.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_thongkeluotnoisoi.php](frames/fr_baocaothongke_thongkeluotnoisoi.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_thongkeluotsieuam.php](frames/fr_baocaothongke_thongkeluotsieuam.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_baocaothongke_thongkeluotxquang.php](frames/fr_baocaothongke_thongkeluotxquang.php) | R | Màn hình điều kiện và AJAX tải fragment báo cáo tương ứng. | — |
| [frames/fr_cauhinhnoisoi.php](frames/fr_cauhinhnoisoi.php) | R | Màn hình/form theo module trong tên file. | `dataservice`, `pk_cauinhnoisoi` |
| [frames/fr_cauhinhsieuam.php](frames/fr_cauhinhsieuam.php) | R | Màn hình/form theo module trong tên file. | `dataservice`, `pk_cauinhsieuam` |
| [frames/fr_dmcachdungthuoc.php](frames/fr_dmcachdungthuoc.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_dmdiachi.php](frames/fr_dmdiachi.php) | Z | Màn hình/form theo module trong tên file. | — |
| [frames/fr_dmdichvu.php](frames/fr_dmdichvu.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_dmduoc.php](frames/fr_dmduoc.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_dmduoc_bk.php](frames/fr_dmduoc_bk.php) | Z | Màn hình/form theo module trong tên file. | — |
| [frames/fr_dmgotat.php](frames/fr_dmgotat.php) | Z | Màn hình/form theo module trong tên file. | — |
| [frames/fr_doimatkhau.php](frames/fr_doimatkhau.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_donthuoc_mau.php](frames/fr_donthuoc_mau.php) | Z | Màn hình/form theo module trong tên file. | — |
| [frames/fr_donthuoc_mau_themmoi.php](frames/fr_donthuoc_mau_themmoi.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_kedonthuoc.php](frames/fr_kedonthuoc.php) | R | Partial khu vực kê đơn/phiếu khám, có nạp phiếu khám thai. | — |
| [frames/fr_khambenh.php](frames/fr_khambenh.php) | R | Màn hình tổng hợp khám, đơn thuốc, dịch vụ, phiếu chuyên biệt và mẫu. | `benhnhan`, `thongtinphongkham` |
| [frames/fr_lichsukham.php](frames/fr_lichsukham.php) | R | Màn hình lịch sử/chi tiết và các thao tác in theo module. | `donthuoc`, `pk_hoso`, `thongtinphongkham` |
| [frames/fr_lichsunoisoi.php](frames/fr_lichsunoisoi.php) | R | Màn hình lịch sử/chi tiết và các thao tác in theo module. | `hashleo`, `pk_noisoi`, `thongtinphongkham` |
| [frames/fr_lichsusieuam.php](frames/fr_lichsusieuam.php) | R | Màn hình lịch sử/chi tiết và các thao tác in theo module. | `hashleo`, `pk_sieuam`, `thongtinphongkham` |
| [frames/fr_lichsuxquang.php](frames/fr_lichsuxquang.php) | R | Màn hình lịch sử/chi tiết và các thao tác in theo module. | `hashleo`, `pk_xquang`, `thongtinphongkham` |
| [frames/fr_menu.php](frames/fr_menu.php) | R | Menu từ database; ShowF tải fragment và dialog. | `menu`, `thongtinphongkham` |
| [frames/fr_noisoi.php](frames/fr_noisoi.php) | R | Màn hình/form theo module trong tên file. | `dataservice`, `pk_cauinhnoisoi`, `pk_vungkhaosatnoisoi` |
| [frames/fr_phieukhamthai.php](frames/fr_phieukhamthai.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_sieuam.php](frames/fr_sieuam.php) | R | Màn hình/form theo module trong tên file. | `dataservice`, `pk_cauinhsieuam`, `pk_vungkhaosatsieuam` |
| [frames/fr_themnguoidung.php](frames/fr_themnguoidung.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_thongtinphongkham.php](frames/fr_thongtinphongkham.php) | Z | Màn hình/form theo module trong tên file. | — |
| [frames/fr_timkiembenhnhan.php](frames/fr_timkiembenhnhan.php) | R | Tiếp nhận và tìm bệnh nhân; mở hồ sơ khám. | `oppinc`, `pk_ip_lienket`, `thongtinphongkham` |
| [frames/fr_vungkhaosatnoisoi.php](frames/fr_vungkhaosatnoisoi.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_vungkhaosatnoisoi_chitiet.php](frames/fr_vungkhaosatnoisoi_chitiet.php) | R | Màn hình/form theo module trong tên file. | `pk_vungkhaosatnoisoi` |
| [frames/fr_vungkhaosatsieuam.php](frames/fr_vungkhaosatsieuam.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_vungkhaosatsieuam_chitiet.php](frames/fr_vungkhaosatsieuam_chitiet.php) | R | Màn hình/form theo module trong tên file. | `pk_vungkhaosatsieuam` |
| [frames/fr_vungkhaosatxquang.php](frames/fr_vungkhaosatxquang.php) | R | Màn hình/form theo module trong tên file. | — |
| [frames/fr_vungkhaosatxquang_chitiet.php](frames/fr_vungkhaosatxquang_chitiet.php) | R | Màn hình/form theo module trong tên file. | `pk_vungkhaosatxquang` |
| [frames/fr_xquang.php](frames/fr_xquang.php) | R | Màn hình/form theo module trong tên file. | `pk_vungkhaosatxquang` |
| [frames/ghifile.php](frames/ghifile.php) | R | Nhận POST ghi/xóa ảnh trong XML tạm. | — |
| [frames/phieukhamphukhoai_Inketqua_leo.php](frames/phieukhamphukhoai_Inketqua_leo.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `pk_hoso`, `thongtinphongkham` |
| [frames/phieukhamhiemmuon_Inketqua_leo.php](frames/phieukhamhiemmuon_Inketqua_leo.php) | R | Bản in theo mẫu phụ khoa, tiêu đề hiếm muộn; chỉ đọc phiếu `loai = khamhiemmuon`. | `pk_hoso`, `pkphieukhamphusan`, `thongtinphongkham` |
| [frames/phieukhamthai_Inketqua_leo.php](frames/phieukhamthai_Inketqua_leo.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `pk_hoso`, `thongtinphongkham` |
| [frames/phieunoisoi_Inketqua_leo.php](frames/phieunoisoi_Inketqua_leo.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `hashleo`, `pk_noisoi`, `thongtinphongkham` |
| [frames/phieuxquang_Inketqua_leo.php](frames/phieuxquang_Inketqua_leo.php) | R | Trang in HTML; kiểm tra dữ liệu lớp, QR và plugin print tại file. | `hashleo`, `pk_xquang`, `thongtinphongkham` |
| [frames/pk_hoso_danhsach.php](frames/pk_hoso_danhsach.php) | Z | File Zend Guard; vai trò danh sách hồ sơ theo tên, chưa đọc thân mã. | — |
| [frames/themnguoidungxuly.php](frames/themnguoidungxuly.php) | R | Endpoint ghi người dùng, nằm trong frames/. | `oppinc`, `pk_nguoidung` |

## 18. Phụ lục schema database cục bộ

Chỉ chứa metadata, không chứa giá trị dữ liệu. **PK** là PRIMARY KEY thật trong schema; **AI** là `auto_increment`; dấu `?` sau kiểu dữ liệu là cho phép NULL. Các cột `id` có index nhưng không phải PK vẫn được ghi là AI, không bị đổi thành PK theo quy ước model.

### 18.1. Bảng nghiệp vụ và cấu hình

Có **27 bảng ngoài nhóm bảng đơn thuốc tháng**. Cột được trình bày theo thứ tự trong schema. Tất cả bảng trong lần khảo sát dùng InnoDB.

#### `pk_benhnhan`

`id` `int(11)` **AI**; `mabn` `varchar(20)` **PK**; `hotenbn` `varchar(255)?`; `diachi` `varchar(255)?`; `gioitinh` `int(11)?`; `ngaysinh` `varchar(20)?`; `mahsgannhat` `varchar(20)?`; `tiensubenh` `longtext?`; `tiensugiadinh` `longtext?`; `tiensubanthan` `text?`; `diungvoithuoc` `text?`; `benhsu` `text?`; `sodienthoai` `varchar(20)?`; `ten` `varchar(50)?`; `ngaykhamgannhat` `datetime?`; `cccd` `varchar(50)?`.

#### `pk_cauinhnoisoi`

`id` `int(11)` **AI**; `macauhinh` `varchar(20)` **PK**; `mauin` `varchar(255)`; `phangiai` `varchar(50)`.

#### `pk_cauinhsieuam`

`id` `int(11)` **AI**; `macauhinh` `varchar(20)` **PK**; `mauin` `varchar(255)`; `phangiai` `varchar(50)`.

#### `pk_dichvu`

`id` `int(11)` **PK, AI**; `mahs` `varchar(20)?`; `dichvu_id` `int(20)?`; `tendichvu` `varchar(255)?`; `dvt` `varchar(50)?`; `soluong` `int(11)?`; `mabs` `varchar(20)?`; `dongia` `decimal(20,0)?`; `tongtien` `decimal(20,0)?`.

#### `pk_dmcachdungthuoc`

`id` `int(11)` **AI**; `kytu` `varchar(20)` **PK**; `cachdung` `varchar(255)?`; `donvidung` `varchar(50)?`; `quydoi` `int(11)?`; `slquydoi` `int(11)?`.

#### `pk_dmdantoc`

`id` `int(11)` **AI**; `code` `varchar(255)?`; `ngay` `date?`; `macode` `varchar(20)` **PK**.

#### `pk_dmdiachi`

`id` `int(11)` **AI**; `matk` `varchar(20)` **PK**; `diachitemp` `varchar(255)?`; `uutien` `int(11)?`.

#### `pk_dmdichvu`

`id` `int(11) unsigned` **PK, AI**; `tendichvu` `varchar(255)?`; `dvt` `varchar(50)?`; `dongia` `decimal(20,0)?`.

#### `pk_dmthuoc`

`id` `int(11)` **AI**; `mathuoc` `varchar(20)` **PK**; `tenthuoc` `varchar(255)?`; `tengoc` `varchar(255)?`; `hamluong` `varchar(255)?`; `donvi` `varchar(20)?`; `dongia` `decimal(20,0)?`.

#### `pk_donthuoc`

`id` `int(11)` **AI**; `madt` `varchar(20)` **PK**; `mahs` `varchar(20)?`; `mathuoc` `varchar(20)?`; `tenthuoc` `varchar(255)?`; `donvi` `varchar(50)?`; `cachdung` `varchar(255)?`; `soluong` `int(11)?`; `mabs` `varchar(20)?`; `dongia` `decimal(20,0)?`; `loai` `int(11)?`.

#### `pk_donthuoc_mau`

`id` `int(11)` **AI**; `madt` `varchar(20)` **PK**; `tendonmau` `varchar(255)?`; `songayuong` `int(11)?`; `tinhtrang` `int(2)`.

#### `pk_donthuoc_mau_chitiet`

`id` `int(11)` **AI**; `madt_mau` `varchar(20)` **PK**; `mathuoc` `varchar(20)?`; `tenthuoc` `varchar(255)?`; `donvi` `varchar(255)?`; `cachdung` `varchar(255)?`; `soluong` `int(11)?`; `madt` `varchar(20)?`.

#### `pk_gotat`

`id` `int(11)` **AI**; `code` `varchar(20)` **PK**; `kytu` `varchar(255)?`; `noidung` `text?`.

#### `pk_hoso`

`id` `int(11)` **AI**; `mahs` `varchar(20)` **PK**; `mabn` `varchar(20)?`; `ngaykham` `datetime?`; `mabs` `varchar(20)?`; `songayuong` `varchar(10)?`; `tinhtrang` `tinyint(2)?`; `ngaytaikham` `datetime`; `loidan` `text?`; `lydokham` `text?`; `chandoan` `text?`; `mach` `varchar(50)?`; `huyetap` `varchar(50)?`; `nhietdo` `varchar(50)?`; `cannang` `varchar(50)?`; `chieucao` `varchar(50)?`; `bmi` `varchar(50)?`; `nhiptho` `varchar(50)?`; `tongtien` `decimal(20,0)?`.

#### `pk_ip_lienket`

`id` `int(11)` **PK, AI**; `ip_wan` `varchar(20)`; `ngay_insert` `datetime?`; `ghichu` `varchar(20)?`.

#### `pk_menu`

`id` `int(11)` **AI**; `mamenu` `varchar(20)` **PK**; `tenmenu` `varchar(255)?`; `icon` `varchar(255)?`; `menu_cha` `varchar(20)?`; `vitri` `int(11)?`; `link` `varchar(255)?`; `danhmuc` `tinyint(2)`.

#### `pk_nguoidung`

`id` `int(11)` **AI**; `manguoidung` `varchar(50)` **PK**; `matkhau` `varchar(255)?`; `tennguoidung` `varchar(255)?`.

#### `pk_noisoi`

`id` `int(11)` **AI**; `maphieuns` `varchar(20)` **PK**; `ngaysa` `datetime?`; `mabn` `varchar(20)?`; `vungmota` `text?`; `ketluan` `text?`; `nguoithuchien` `varchar(255)?`; `manguoithuchien` `varchar(20)?`; `tenvungkhaosat` `varchar(255)?`; `tinhtrang` `int(2)`; `mavks` `varchar(50)?`; `ngayinsert` `datetime`.

#### `pk_phieukhamphusan`

`id` `int(11)` **AI**; `mahs` `varchar(50)` **PK**; `loai` `varchar(255)?`; `khamtoanthan` `varchar(255)?`; `tongkhamkhac` `text?`; `phanphu` `varchar(255)?`; `tuicung` `varchar(255)?`; `khamphukhac` `text?`; `becaotucung` `varchar(255)?`; `timthai1` `varchar(255)?`; `timthai2` `varchar(255)?`; `cogo` `varchar(255)?`; `tongtrang` `varchar(255)?`; `tim` `varchar(255)?`; `phoi` `varchar(255)?`; `bung` `varchar(255)?`; `chieucaotucung` `varchar(255)?`; `amho` `varchar(255)?`; `amdao` `varchar(255)?`; `cotucung` `varchar(255)?`; `tucung` `varchar(255)?`; `ngoithai` `varchar(255)?`; `oi` `varchar(255)?`; `khungchau` `varchar(255)?`; `yeutonguyco` `text?`; `huongxutri` `text?`; `toathuoc` `text?`; `chidinh` `text?`; `taikham` `text?`; `tuoithai` `text?`; `ngaydusanh` `varchar(50)?`; `dando` `tinytext?`.

#### `pk_phieukhamphusan_mau`

`id` `int(11)` **AI**; `mahs` `varchar(50)` **PK**; `loai` `varchar(255)?`; `khamtoanthan` `varchar(255)?`; `tongkhamkhac` `text?`; `phanphu` `varchar(255)?`; `tuicung` `varchar(255)?`; `khamphukhac` `text?`; `becaotucung` `varchar(255)?`; `timthai1` `varchar(255)?`; `timthai2` `varchar(255)?`; `cogo` `varchar(255)?`; `tongtrang` `varchar(255)?`; `tim` `varchar(255)?`; `phoi` `varchar(255)?`; `bung` `varchar(255)?`; `chieucaotucung` `varchar(255)?`; `amho` `varchar(255)?`; `amdao` `varchar(255)?`; `cotucung` `varchar(255)?`; `tucung` `varchar(255)?`; `ngoithai` `varchar(255)?`; `oi` `varchar(255)?`; `khungchau` `varchar(255)?`; `yeutonguyco` `text?`; `huongxutri` `text?`; `toathuoc` `text?`; `chidinh` `text?`; `taikham` `text?`; `tuoithai` `text?`; `ngaydusanh` `varchar(50)?`; `dando` `tinytext?`; `loidan` `text?`; `lydokham` `text?`; `chandoan` `text?`; `mach` `varchar(50)?`; `huyetap` `varchar(50)?`; `nhietdo` `varchar(50)?`; `cannang` `varchar(50)?`; `chieucao` `varchar(50)?`; `tenmau` `varchar(255)?`; `bmi` `varchar(50)?`; `nhiptho` `varchar(50)?`.

#### `pk_sieuam`

`id` `int(11)` **AI**; `maphieusa` `varchar(20)` **PK**; `ngaysa` `datetime?`; `mabn` `varchar(20)?`; `vungmota` `text?`; `ketluan` `text?`; `nguoithuchien` `varchar(255)?`; `manguoithuchien` `varchar(20)?`; `tenvungkhaosat` `varchar(255)?`; `tinhtrang` `int(2)`; `mavks` `varchar(50)?`; `ngayinsert` `datetime`.

#### `pk_thongtinphongkham`

`id` `int(11)` **AI**; `tenphongkham` `varchar(255)?`; `diachiphongkham` `varchar(255)?`; `tell` `varchar(255)?`; `icon` `longtext?`; `tenbacsi` `varchar(255)?`; `mabs` `varchar(255)?`; `macoso` `varchar(20)` **PK**.

#### `pk_vungkhaosatnoisoi`

`id` `int(11)` **AI**; `mavks` `varchar(20)` **PK**; `tenvks` `varchar(255)?`; `motavks` `text?`; `ketluan` `text?`; `stt` `int(255)`.

#### `pk_vungkhaosatsieuam`

`id` `int(11)` **AI**; `mavks` `varchar(20)` **PK**; `tenvks` `varchar(255)?`; `motavks` `text?`; `ketluan` `text?`; `stt` `int(255)`.

#### `pk_vungkhaosatxquang`

`id` `int(11)` **AI**; `mavks` `varchar(20)` **PK**; `tenvks` `varchar(255)?`; `motavks` `text?`; `ketluan` `text?`; `stt` `int(255)`.

#### `pk_xquang`

`id` `int(11)` **AI**; `maphieuxq` `varchar(20)` **PK**; `ngaysa` `datetime?`; `mabn` `varchar(20)?`; `vungmota` `text?`; `ketluan` `text?`; `nguoithuchien` `varchar(255)?`; `manguoithuchien` `varchar(20)?`; `tenvungkhaosat` `varchar(255)?`; `tinhtrang` `int(2)`; `mavks` `varchar(50)?`; `ngayinsert` `datetime`.

#### `tyt_luuid`

`id` `int(11)` **AI**; `kitu` `varchar(50)`; `IDHT` `int(8)`; `thang` `varchar(2)`; `nam` `varchar(2)`; `ghichu` `text?`.

### 18.2. Các bảng đơn thuốc tháng

Có **28 bảng** khớp mẫu `pk_donthuocMMYYYY` ở database cục bộ. Bảng `pk_donthuoc` cơ sở đã được liệt kê ở trên. Các nhóm dưới đây được gom theo chữ ký schema cột để tránh lặp lại toàn bộ metadata.

#### Nhóm schema tháng 1: 7 bảng

**Tên bảng:** `pk_donthuoc012020`, `pk_donthuoc022024`, `pk_donthuoc042020`, `pk_donthuoc042024`, `pk_donthuoc052023`, `pk_donthuoc092023`, `pk_donthuoc112019`.

**Cột:**

- `id`: `int(11)` AI.
- `madt`: `varchar(20)` PK.
- `mahs`: `varchar(20)?`.
- `mathuoc`: `varchar(20)?`.
- `tenthuoc`: `varchar(255)?`.
- `donvi`: `varchar(50)?`.
- `cachdung`: `varchar(255)?`.
- `soluong`: `int(11)?`.
- `mabs`: `varchar(20)?`.

#### Nhóm schema tháng 2: 21 bảng

**Tên bảng:** `pk_donthuoc012026`, `pk_donthuoc022025`, `pk_donthuoc022026`, `pk_donthuoc032025`, `pk_donthuoc032026`, `pk_donthuoc042026`, `pk_donthuoc052025`, `pk_donthuoc052026`, `pk_donthuoc062024`, `pk_donthuoc062025`, `pk_donthuoc062026`, `pk_donthuoc072025`, `pk_donthuoc072026`, `pk_donthuoc082025`, `pk_donthuoc082026`, `pk_donthuoc092025`, `pk_donthuoc092026`, `pk_donthuoc102025`, `pk_donthuoc102026`, `pk_donthuoc112025`, `pk_donthuoc122025`.

**Cột:**

- `id`: `int(11)` AI.
- `madt`: `varchar(20)` PK.
- `mahs`: `varchar(20)?`.
- `mathuoc`: `varchar(20)?`.
- `tenthuoc`: `varchar(255)?`.
- `donvi`: `varchar(50)?`.
- `cachdung`: `varchar(255)?`.
- `soluong`: `int(11)?`.
- `mabs`: `varchar(20)?`.
- `dongia`: `decimal(20,0)?`.
- `loai`: `int(11)?`.

### 18.3. Lưu ý khi dùng schema này

- Không có FOREIGN KEY khai báo trong metadata khảo sát. Quan hệ trong tài liệu dựa vào SQL/caller, không bảo đảm database tự cascade xóa.
- Nhiều `id` tự tăng chỉ có index thường. Không mặc định mọi `id` là PRIMARY KEY hoặc có UNIQUE constraint.
- Các model TYT được khai báo trong source không tự tạo ra bảng. Không dùng danh sách model thay danh sách bảng thật.
- Schema này không phải SQL migration hoặc bản backup; không chứa default value, dữ liệu, trigger hay toàn bộ định nghĩa index.
- Khi làm thay đổi cấu trúc, đọc schema hiện tại lần nữa; tài liệu mô tả trạng thái tại ngày khảo sát.


## 19. Nguồn tham chiếu trong repository

- [index.php](index.php), [đăng nhập](dangnhap_xuly.php), [đăng xuất](dangxuat_xuly.php).
- [Cấu hình mẫu](lp-config.example.php), [cấu hình IIS](web.config), [script IIS](scripts/start-iis.ps1), [quy tắc Git](.gitignore).
- [Hướng dẫn cập nhật SQL](scripts/sql/README.md), [mẫu script SQL](scripts/sql/TEMPLATE.sql), [skill AI của dự án](.agents/skills/bshong-development/SKILL.md).
- [CRUD tổng quát](classes/oppinc.php), [lớp bệnh nhân](classes/benhnhan.php), [lớp hồ sơ](classes/pk_hoso.php), [lớp đơn thuốc](classes/donthuoc.php), [báo cáo](classes/baocaothongke.php).
- [Khởi tạo Eloquent](classes/qvLinqDatabase.php), [các model Eloquent](classes/qvDataLaravels.php), [DatabaseManager đã chỉnh](classes/Illuminate/Database/DatabaseManager.php), [Model đã chỉnh](classes/Illuminate/Database/Eloquent/Model.php).
- [Màn hình tiếp nhận](frames/fr_timkiembenhnhan.php), [màn hình khám](frames/fr_khambenh.php), [menu](frames/fr_menu.php).
- [Lưu hồ sơ](actions/hoso_capnhat.php), [lưu đơn thuốc](actions/donthuoc_capnhat.php), [lưu dịch vụ](actions/dichvu_capnhat.php).
- [XML ảnh tạm](frames/database_xml.php), [XML kết quả](frames/database_xml_ketqua.php), [endpoint ảnh tạm](frames/ghifile.php).

Metadata thư viện và database được đối chiếu trực tiếp tại máy khảo sát. Khi source hoặc schema thay đổi, cập nhật lại những mục bị ảnh hưởng thay vì coi mọi số lượng và chi tiết triển khai ở tài liệu này là bất biến.
