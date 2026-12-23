# Website R&Y VINA – Hướng dẫn cài đặt trên XAMPP

Website giới thiệu doanh nghiệp cho **CÔNG TY TNHH R&Y VINA** (MST 0108186920), viết bằng PHP thuần + MySQL, chạy trực tiếp trên XAMPP – không cần framework.

## Tính năng
- Trang chủ, Giới thiệu, Sản phẩm (lọc theo hãng, theo danh mục + tìm kiếm tức thì, không dấu vẫn tìm được), Dịch vụ, Liên hệ.
- **Form yêu cầu báo giá**: kiểm tra dữ liệu, chống spam (CSRF token, honeypot, giới hạn tần suất), lưu vào MySQL, tuỳ chọn gửi email thông báo.
- **Trang quản trị** `/admin`: xem yêu cầu báo giá, đổi trạng thái (Mới / Đang xử lý / Đã báo giá / Đã đóng), xoá, xuất Excel (CSV).
- **Song ngữ Việt – Anh**: nút chuyển VI | EN trên header, ghi nhớ lựa chọn; thẻ hreflang cho SEO; yêu cầu báo giá ghi lại ngôn ngữ khách dùng (nhãn EN trong trang quản trị).
- Responsive (điện thoại / máy tính bảng), nút Zalo – Hotline – Facebook nổi, SEO cơ bản (meta, Open Graph, Schema.org Organization).

## Cài đặt (Windows + XAMPP)

1. Cài **XAMPP** (PHP 8.1 trở lên), mở XAMPP Control Panel → **Start** Apache và MySQL.
2. Copy thư mục `website` vào `C:\xampp\htdocs\` và đổi tên thành `ryvina`
   → đường dẫn: `C:\xampp\htdocs\ryvina\index.php`
3. Mở `http://localhost/phpmyadmin` → tab **Nhập (Import)** → chọn file `database.sql` → **Thực hiện**.
   (Tạo CSDL `ryvina_db` và bảng `quote_requests`.)
4. Mở `config.php`, điền các mục `[CẬP NHẬT]`: hotline, điện thoại, email, Zalo.
   Nếu MySQL của bạn có mật khẩu root, sửa `'pass'` trong mục `db`.
5. Truy cập **http://localhost/ryvina** để xem website.
6. Quản trị: **http://localhost/ryvina/admin** – tài khoản `admin` / mật khẩu `RyVina@2026`.
   **Đổi mật khẩu ngay**: mở `http://localhost/ryvina/admin/hash.php`, nhập mật khẩu mới, copy mã hash và dán vào `'password_hash'` trong `config.php`.

> Chạy thử không cần MySQL: trong `config.php` đặt `'driver' => 'sqlite'` (dữ liệu lưu ở `data/ryvina.sqlite`).

## Song ngữ Việt – Anh
- Bản tiếng Anh: thêm `?lang=en` vào địa chỉ, ví dụ `http://localhost/ryvina/?lang=en` (hoặc bấm nút **EN** trên menu). Lựa chọn được lưu bằng cookie.
- Chữ trên giao diện nằm ngay trong từng trang dưới dạng `tr('Tiếng Việt', 'English')` – sửa câu nào thì sửa cả hai vế.
- Sản phẩm/dịch vụ tiếng Anh: `data/catalog.en.php` (giữ nguyên mã danh mục như `dao-phay`, `mui-khoan` để link chạy đúng ở cả hai ngôn ngữ). **Thêm dụng cụ thì thêm ở cả `catalog.php` và `catalog.en.php`.** Riêng robot và thiết bị thị giác nằm chung một file `data/hang-chinh.php`, mỗi câu viết dạng `tr('Tiếng Việt', 'English')`.
- Địa chỉ & giờ làm việc tiếng Anh: `address_en`, `working_hours_en` trong `config.php`.
- Đã cài bản cũ (chưa song ngữ)? Chạy lệnh nâng cấp CSDL ở cuối `database.sql`.

## Chỉnh sửa nội dung

| Muốn sửa | File |
|---|---|
| Tên, địa chỉ, SĐT, email, Zalo, giờ làm việc, bản đồ | `config.php` |
| Robot Dobot, FAIRINO, thiết bị SmartMore (cả hai ngôn ngữ) | `data/hang-chinh.php` |
| Ảnh sản phẩm | `assets/img/products/` (nên 480 × 360, `.webp` / `.jpg` / `.png`), tên file ghi ở `'image'` của sản phẩm |
| Tên và thứ tự nhóm hãng, dụng cụ gia công, dịch vụ, ngành phục vụ | `data/catalog.php` (tiếng Việt), `data/catalog.en.php` (tiếng Anh) |
| Logo, icon trình duyệt | `assets/img/` (`logo.png`, `logo-mark.png`, `favicon.png`, `apple-touch-icon.png`) |
| Màu sắc, font, bố cục | `assets/css/style.css` (biến màu ở đầu file) |
| Header / menu / footer | `includes/header.php`, `includes/footer.php` |
| Nội dung từng trang | `index.php`, `gioi-thieu.php`, `san-pham.php`, `dich-vu.php`, `lien-he.php` |

Gợi ý yêu cầu cho Claude (extension VS Code), mở thư mục `C:\xampp\htdocs\ryvina`:
- *"Thêm 10 sản phẩm mũi khoan theo file Excel này vào data/catalog.php"*
- *"Thêm ảnh thật cho nhóm dao phay: ảnh trong assets/img/products, khai báo 'image' trong catalog.php và catalog.en.php"*
- *"Thêm bản tiếng Hàn (ko) cho website, làm giống cách bản tiếng Anh đang làm"*
- *"Thêm trang Tin tức có quản trị bài viết trong /admin"*

## Thông tin cần công ty xác nhận trước khi đưa lên mạng
Website được dựng từ thông tin đăng ký doanh nghiệp công khai (tên, MST, ngày thành lập, người đại diện, địa chỉ) và dữ liệu hải quan cho thấy công ty nhập khẩu dụng cụ cắt gọt kim loại. Các phần sau là **nội dung mẫu**, cần sửa theo thực tế:
- Số điện thoại, email, Zalo (đang để trống – tự ẩn khỏi giao diện).
- Danh sách dụng cụ gia công và thông số trong `data/catalog.php` và `data/catalog.en.php`.
- Robot và thiết bị thị giác trong `data/hang-chinh.php`: thông số lấy từ tài liệu công khai của Dobot, FAIRINO, SmartMore (12/2026). Xoá các mẫu công ty không bán.
- **Ảnh sản phẩm** thuộc về Dobot, FAIRINO và SmartMore: xác nhận với từng hãng rằng công ty được dùng ảnh trên website.
- Bản dịch tiếng Anh: nên nhờ người thạo tiếng Anh kỹ thuật duyệt lại trước khi chạy chính thức.
- Tầm nhìn / sứ mệnh / quy trình dịch vụ, các con số trên trang chủ ("24h phản hồi"…).
- Địa chỉ: đối chiếu lại tên phường sau sắp xếp đơn vị hành chính 2025.

## Đưa lên hosting
1. Mua hosting PHP 8.x + MySQL và tên miền (vd. `ryvina.vn`).
2. Upload toàn bộ thư mục qua File Manager/FTP, tạo CSDL và import `database.sql`, sửa `db` trong `config.php`.
3. Cài SSL (Let's Encrypt), **xoá `admin/hash.php`**, đặt `notify_email` để nhận email báo giá.
4. File `.htaccess` đã chặn truy cập trực tiếp `config.php`, `database.sql`, thư mục `includes/` và `data/`.
