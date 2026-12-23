# Website R&Y VINA – Hướng dẫn cài đặt trên XAMPP

Website giới thiệu doanh nghiệp cho **CÔNG TY TNHH R&Y VINA** (MST 0108186920), viết bằng PHP thuần + MySQL, chạy trực tiếp trên XAMPP – không cần framework.

## Tính năng
- Trang chủ, Sản phẩm (lọc theo hãng, theo danh mục + tìm kiếm tức thì, không dấu vẫn tìm được), Ứng dụng, Dịch vụ, Giới thiệu, Liên hệ.
- **Menu sản phẩm có ảnh**: rê chuột vào "Sản phẩm" (hoặc bấm mũi tên trên điện thoại) để thấy ngay các nhóm hàng.
- **Trang chi tiết cho từng sản phẩm** (`chi-tiet.php?sp=…`): ảnh lớn, thông số đầy đủ, ứng dụng phù hợp, thông tin cần gửi khi hỏi giá, sản phẩm liên quan.
- **Trang Ứng dụng** (`ung-dung.php`): chọn thiết bị theo công đoạn, và **bảng chọn robot** theo tải trọng, tầm với, hãng.
- **Form yêu cầu báo giá**: kiểm tra dữ liệu, chống spam (CSRF token, honeypot, giới hạn tần suất), lưu vào MySQL, tuỳ chọn gửi email thông báo.
- **Trang quản trị** `/admin`: xem yêu cầu báo giá, đổi trạng thái (Mới / Đang xử lý / Đã báo giá / Đã đóng), giao người phụ trách, xoá, xuất Excel (CSV).
- **Quản lý sản phẩm** ngay trong trang quản trị: thêm, sửa, ẩn, xếp thứ tự, tải ảnh lên, nhập tiếng Việt và tiếng Anh; sửa điện thoại, email, Zalo.
- **Lập báo giá** ngay trong trang quản trị: điền sẵn từ yêu cầu của khách, 11 loại tiền, tiếng Việt hoặc tiếng Anh, in ra PDF khổ A4 theo màu logo.
- **Mỗi người một tài khoản quản trị**: hai mức quyền, khoá tài khoản khi nghỉ việc, nhật ký ai đã làm gì, chặn dò mật khẩu.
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
6. Quản trị: **http://localhost/ryvina/admin** – lần đầu đăng nhập bằng `admin` / `RyVina@2026`, website sẽ yêu cầu bạn tạo tài khoản riêng ngay. Sau đó tài khoản `admin` này không dùng được nữa.

> Chạy thử không cần MySQL: trong `config.php` đặt `'driver' => 'sqlite'` (dữ liệu lưu ở `data/ryvina.sqlite`).

## Tài khoản quản trị
Vào **/admin → Tài khoản**.

| Việc | Nhân viên | Quản trị chính |
|---|---|---|
| Xem yêu cầu báo giá, đổi trạng thái, giao người phụ trách, xuất Excel | ✓ | ✓ |
| Đổi mật khẩu của mình | ✓ | ✓ |
| Lập, xem, in báo giá; sửa báo giá của mình | ✓ | ✓ |
| Thêm, sửa, ẩn, xếp thứ tự sản phẩm | ✓ | ✓ |
| Xoá yêu cầu và báo giá, sửa mọi báo giá, sửa Mẫu báo giá | | ✓ |
| Xoá hẳn sản phẩm tự thêm, sửa thông tin công ty | | ✓ |
| Thêm người, đổi quyền, khoá / mở khoá, đặt lại mật khẩu, xem nhật ký | | ✓ |

- **Thêm người**: nhập họ tên, tên đăng nhập, quyền. Website tạo một mật khẩu tạm và chỉ hiện một lần; người dùng phải tự đặt mật khẩu mới khi đăng nhập lần đầu.
- **Có người nghỉ việc**: bấm **Khoá**, họ bị thoát ra ngay. Tài khoản không bị xoá để nhật ký và tên người phụ trách vẫn còn.
- **Quên mật khẩu**: quản trị chính bấm **Đặt lại mật khẩu**. Nên có ít nhất hai quản trị chính. Nếu chỉ có một và người đó quên: tạo mã tại `http://localhost/ryvina/admin/hash.php`, rồi dán vào cột `password_hash` của tài khoản đó trong bảng `admin_users` (phpMyAdmin).
- Nhập sai 5 lần thì tài khoản đó bị chặn 10 phút trên mạng đang dùng.
- Các bảng `admin_users`, `admin_log`, `admin_settings`, `quotes` tự được tạo khi mở `/admin` lần đầu, kể cả khi nâng cấp từ bản cũ; các yêu cầu báo giá đã có vẫn giữ nguyên.

## Quản lý sản phẩm
Vào **/admin → Sản phẩm**. Bấm Lưu là website đổi ngay, không cần sửa mã.

- **Thêm**: bấm **+ Thêm sản phẩm**, hoặc **Nhân bản** một mẫu gần giống rồi sửa cho nhanh. Cần tối thiểu tên và danh mục.
- **Ảnh**: JPG, PNG hoặc WebP, nên có nền trắng hoặc trong suốt và rộng từ 960 trở lên. Trình duyệt tự thu nhỏ trước khi gửi.
- **Thông số**: ba dòng đầu hiện trên thẻ sản phẩm. Các tên quen thuộc (Tải trọng, Tầm với, Đường kính…) tự có tiếng Anh; ô tiếng Anh để trống thì dùng chữ mờ trong ô.
- **Tiếng Anh** để trống thì trang tiếng Anh hiện tên và mô tả tiếng Việt.
- **Ngừng bán**: bấm **Ẩn**, khi cần thì **Hiện** lại. Sản phẩm có sẵn không xoá được, chỉ ẩn; sửa nhầm thì bấm **Lấy lại bản gốc**.
- **Địa chỉ trang** của sản phẩm mới đặt theo tên lúc tạo và giữ nguyên khi đổi tên, để đường dẫn đã gửi khách không bị hỏng.
- Ba ảnh lớn trên banner trang chủ là ảnh riêng, đổi trong `index.php` và `assets/img/banner/`.
- **Điện thoại, email, Zalo, địa chỉ, bản đồ**: quản trị chính sửa ở mục **Công ty**.

**Sao lưu**: nội dung đã sửa nằm ở `data/website.json`, ảnh tải lên ở `assets/img/products/tai-len/` và `assets/img/products/lg/tai-len/`. Hãy chép các mục này cùng với CSDL. Khi cập nhật mã, chép đè file mới lên, **không xoá thư mục cũ**. Hai thư mục `data/` và `assets/img/products/` phải cho phép ghi.

## Báo giá
Vào **/admin → Báo giá → Lập báo giá mới**, hoặc bấm **+ Lập báo giá** ở một yêu cầu của khách để điền sẵn thông tin.

- **Trước khi gửi báo giá đầu tiên**: quản trị chính vào **Mẫu báo giá** điền điện thoại, tài khoản ngân hàng, và sửa điều khoản thanh toán, bảo hành theo đúng chính sách của công ty (nội dung có sẵn chỉ là mẫu).
- **Lấy file PDF**: ở bản in bấm **In / Lưu PDF**, mục Máy in chọn "Lưu dưới dạng PDF". Nên dùng Chrome hoặc Edge để có số trang.
- **Loại tiền**: chọn trong form. Nếu đã nhập đơn giá, website hỏi có đổi theo tỷ giá không. Báo giá ngoại tệ có ghi tỷ giá thì in thêm số tiền quy đổi VND để tham khảo. Thêm loại tiền khác: một dòng trong `data/bao-gia.php`.
- **Gõ số**: `12.500.000`, `12500000`, `1.250,50` hay `1,250.50` đều được. Rời khỏi ô, số được viết lại để bạn kiểm tra.
- **Thuế GTGT**: chọn riêng từng dòng; mức mặc định đổi ở Mẫu báo giá.
- **Quyền**: ai cũng lập, xem, in và nhân bản được. Chỉ người lập và quản trị chính sửa được. Chỉ quản trị chính xoá được và sửa Mẫu báo giá (có tài khoản ngân hàng).
- **Số báo giá** `BG-năm-số thứ tự` tự tăng, không dùng lại số đã xoá.

## Song ngữ Việt – Anh
- Bản tiếng Anh: thêm `?lang=en` vào địa chỉ, ví dụ `http://localhost/ryvina/?lang=en` (hoặc bấm nút **EN** trên menu). Lựa chọn được lưu bằng cookie.
- Chữ trên giao diện nằm ngay trong từng trang dưới dạng `tr('Tiếng Việt', 'English')` – sửa câu nào thì sửa cả hai vế.
- Sản phẩm/dịch vụ tiếng Anh: `data/catalog.en.php` (giữ nguyên mã danh mục như `dao-phay`, `mui-khoan` để link chạy đúng ở cả hai ngôn ngữ). **Thêm dụng cụ thì thêm ở cả `catalog.php` và `catalog.en.php`.** Riêng robot và thiết bị thị giác nằm chung một file `data/hang-chinh.php`, mỗi câu viết dạng `tr('Tiếng Việt', 'English')`.
- Địa chỉ & giờ làm việc tiếng Anh: `address_en`, `working_hours_en` trong `config.php`.
- Đã cài bản cũ (chưa song ngữ)? Chạy lệnh nâng cấp CSDL ở cuối `database.sql`.

## Chỉnh sửa nội dung
Sản phẩm và thông tin liên hệ nên sửa trong trang quản trị (xem **Quản lý sản phẩm**). Sản phẩm đã sửa ở đó được ưu tiên hơn các file dưới đây.

| Muốn sửa | File |
|---|---|
| Tên, địa chỉ, SĐT, email, Zalo, giờ làm việc, bản đồ | `config.php` |
| Robot Dobot, FAIRINO, thiết bị SmartMore (cả hai ngôn ngữ) | `data/hang-chinh.php` |
| Ảnh sản phẩm | `assets/img/products/` (nên 480 × 360, `.webp` / `.jpg` / `.png`), tên file ghi ở `'image'` của sản phẩm. Ảnh lớn cho trang chi tiết: cùng tên file, đặt trong `assets/img/products/lg/` (960 × 720), không bắt buộc |
| Các ứng dụng và thiết bị gợi ý (cả hai ngôn ngữ) | `data/ung-dung.php`, ảnh trong `assets/img/ung-dung/` (720 × 450) |
| Ba sản phẩm trên banner trang chủ | `$showcase` ở đầu `index.php`, ảnh nền trong suốt trong `assets/img/banner/` |
| Ảnh dải sản phẩm ở đầu trang mỗi hãng | `assets/img/banner/day-dobot.webp`, `day-fairino.webp`, `day-smartmore.webp` |
| Tên và thứ tự nhóm hãng, dụng cụ gia công, dịch vụ, ngành phục vụ | `data/catalog.php` (tiếng Việt), `data/catalog.en.php` (tiếng Anh) |
| Logo, icon trình duyệt | `assets/img/` (`logo.png`, `logo-mark.png`, `favicon.png`, `apple-touch-icon.png`) |
| Màu sắc, font, bố cục | `assets/css/style.css` (biến màu ở đầu file) |
| Header / menu / footer | `includes/header.php`, `includes/footer.php` |
| Bảng danh mục trên menu, thẻ sản phẩm, dải kêu gọi liên hệ | `includes/parts.php` |
| Nội dung từng trang | `index.php`, `san-pham.php`, `chi-tiet.php`, `ung-dung.php`, `dich-vu.php`, `gioi-thieu.php`, `lien-he.php` |

**Địa chỉ trang chi tiết**: mã sau `?sp=` là tên file ảnh (`dobot-cr10a.webp` → `chi-tiet.php?sp=dobot-cr10a`). Sản phẩm chưa có ảnh thì lấy mã danh mục và số thứ tự (`dao-phay-1`), nên đổi thứ tự là đổi địa chỉ. Muốn cố định thì thêm `'slug' => 'ma-rieng'` cho sản phẩm đó.

**Bảng chọn robot** tự lấy từ dòng `Tải trọng` và `Tầm với` của các nhóm có `'chon' => true` trong `data/hang-chinh.php`. Thêm robot mới vào nhóm đó là tự xuất hiện.

Gợi ý yêu cầu cho Claude (extension VS Code), mở thư mục `C:\xampp\htdocs\ryvina`:
- *"Thêm 10 sản phẩm mũi khoan theo file Excel này vào data/catalog.php"*
- *"Thêm ảnh thật cho nhóm dao phay: ảnh trong assets/img/products, khai báo 'image' trong catalog.php và catalog.en.php"*
- *"Thêm bản tiếng Hàn (ko) cho website, làm giống cách bản tiếng Anh đang làm"*
- *"Thêm trang Tin tức có quản trị bài viết trong /admin"*

## Thông tin cần công ty xác nhận trước khi đưa lên mạng
Website được dựng từ thông tin đăng ký doanh nghiệp công khai (tên, MST, ngày thành lập, người đại diện, địa chỉ) và dữ liệu hải quan cho thấy công ty nhập khẩu dụng cụ cắt gọt kim loại. Các phần sau là **nội dung mẫu**, cần sửa theo thực tế:
- Số điện thoại, email, Zalo (đang để trống – tự ẩn khỏi giao diện): nhập ở **/admin → Công ty**.
- Danh sách dụng cụ gia công và thông số trong `data/catalog.php` và `data/catalog.en.php`.
- Robot và thiết bị thị giác trong `data/hang-chinh.php`: thông số lấy từ tài liệu công khai của Dobot, FAIRINO, SmartMore (12/2026). Ẩn các mẫu công ty không bán.
- **Ảnh sản phẩm, ảnh ứng dụng và ảnh trên banner** thuộc về Dobot, FAIRINO và SmartMore: xác nhận với từng hãng rằng công ty được dùng ảnh trên website.
- Ảnh **Dobot CR16AL** lấy đúng từ trang của Dobot nhưng thân robot in chữ "CR10A": nên xin Dobot ảnh đúng mẫu.
- Thiết bị gợi ý cho từng ứng dụng trong `data/ung-dung.php`: kỹ sư của công ty nên xem lại.
- Bản dịch tiếng Anh: nên nhờ người thạo tiếng Anh kỹ thuật duyệt lại trước khi chạy chính thức.
- Tầm nhìn / sứ mệnh / quy trình dịch vụ, các con số trên trang chủ ("24h phản hồi"…).
- Địa chỉ: đối chiếu lại tên phường sau sắp xếp đơn vị hành chính 2025.

## Đưa lên hosting
1. Mua hosting PHP 8.x + MySQL và tên miền (vd. `ryvina.vn`).
2. Upload toàn bộ thư mục qua File Manager/FTP, tạo CSDL và import `database.sql`, sửa `db` trong `config.php`.
3. **Đổi mật khẩu lần đầu trước khi upload**: trên máy XAMPP mở `http://localhost/ryvina/admin/hash.php`, nhập mật khẩu mới, chép mã vào `'password_hash'` trong `config.php`. Mật khẩu mặc định bị từ chối khi website chạy trên mạng. Không đưa `config.php` này lên GitHub.
4. Cài SSL (Let's Encrypt), **xoá `admin/hash.php`**, nhập email nhận yêu cầu báo giá ở **/admin → Công ty**.
5. Mở `/admin` ngay, đăng nhập bằng `admin` và mật khẩu ở bước 3, tạo tài khoản riêng rồi thêm mọi người.
6. File `.htaccess` đã chặn truy cập trực tiếp `config.php`, `database.sql`, thư mục `includes/` và `data/`.
