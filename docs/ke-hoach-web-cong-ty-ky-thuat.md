# Kế hoạch xây dựng website công ty Kỹ thuật – Công nghệ công nghiệp
### Công cụ: Claude Code (extension VS Code) + XAMPP

> Bản triển khai thực tế cho R&Y VINA nằm trong thư mục [`website/`](../website/README.md) (PHP thuần + MySQL, chạy ngay trên XAMPP). Kế hoạch dưới đây là lộ trình đầy đủ để phát triển tiếp.

## 1. Lựa chọn công nghệ

| Hạng mục | Lựa chọn | Lý do |
|---|---|---|
| Máy chủ local | XAMPP 8.2 (Apache + MariaDB + PHP 8.2) | Cài nhanh trên Windows, đủ để phát triển và chạy thử |
| Nền tảng | PHP thuần (bản hiện tại) → WordPress + theme tự viết hoặc Laravel khi cần mở rộng | Bản PHP thuần nhẹ, dễ hiểu; WordPress giúp nhân viên tự cập nhật nội dung; Laravel cho nghiệp vụ riêng (cổng khách hàng, báo giá tự động) |
| Soạn code | VS Code + extension Claude Code | Claude đọc/sửa trực tiếp file trong `htdocs`, chạy lệnh, kiểm tra lỗi |
| Quản lý mã nguồn | Git + GitHub (repo private) | Lưu lịch sử, quay lại khi sửa sai |

## 2. Chuẩn bị môi trường
1. Cài XAMPP bản PHP 8.2 vào `C:\xampp`, Start Apache + MySQL. Cổng 80 bị chiếm → đổi `Listen 8080` trong `httpd.conf`.
2. `php.ini`: `upload_max_filesize = 64M`, `post_max_size = 64M`, `memory_limit = 512M`, bật `extension=intl, gd, zip`.
3. Đặt mật khẩu root MySQL trong phpMyAdmin.
4. (Tuỳ chọn) Virtual host `ryvina.local` trong `httpd-vhosts.conf` + dòng `127.0.0.1 ryvina.local` trong file `hosts`.
5. Cài VS Code, Git, Node.js LTS, Composer; thêm `C:\xampp\php` và `C:\xampp\mysql\bin` vào PATH.
6. VS Code → Extensions → **Claude Code** → đăng nhập → mở thư mục dự án.
7. Tạo `CLAUDE.md` ở thư mục gốc mô tả: môi trường, cấu trúc thư mục, màu thương hiệu (lấy từ logo: xanh dương `#1FA9CE`, xanh lá `#6EAE23`; nền tối `#0A3544`), font Be Vietnam Pro, quy tắc bảo mật (escape output, prepared statement, CSRF), commit sau mỗi tính năng.

## 3. Sitemap
- Trang chủ · Giới thiệu (về chúng tôi, năng lực, chứng chỉ) · Sản phẩm (danh mục, chi tiết + thông số + datasheet + nút báo giá) · Dịch vụ · Dự án tiêu biểu · Tin tức – kiến thức kỹ thuật · Tuyển dụng · Tài liệu tải về · Liên hệ / Yêu cầu báo giá.
- Thành phần ngành công nghiệp: nút "Yêu cầu báo giá" cố định, bảng thông số kỹ thuật, logo đối tác/hãng, con số năng lực, nút Zalo/Hotline nổi.

## 4. Lộ trình (4–5 tuần)
| Tuần | Nội dung |
|---|---|
| 1 | Nền tảng: cấu trúc code, CSDL, header/footer, cấu hình, git |
| 2 | Giao diện: trang chủ, sản phẩm (lọc, tìm kiếm), giới thiệu, dịch vụ, liên hệ – responsive |
| 3 | Chức năng: form báo giá (lưu DB, email, chống spam), trang quản trị, đa ngôn ngữ Việt–Anh, Schema JSON-LD |
| 3–4 | Nội dung: ảnh thật, catalogue, nhập sản phẩm từ Excel (Claude viết script import), bài viết SEO |
| 4 | Tối ưu & bảo mật: nén ảnh WebP, cache, PageSpeed ≥ 90; rà soát XSS/SQL injection/CSRF bằng Claude; kiểm thử trên điện thoại |
| 5 | Lên hosting: tên miền .vn, hosting PHP 8 + MySQL, SSL, email tên miền (SPF/DKIM/DMARC), sao lưu tự động, Google Search Console + GA4 |

> XAMPP chỉ dùng để phát triển – không dùng làm máy chủ chính thức.

## 5. Làm việc hiệu quả với Claude
1. Giao từng việc nhỏ, rõ ràng (một trang, một chức năng).
2. Dùng **Plan mode** (Shift+Tab) cho việc lớn: duyệt kế hoạch trước khi Claude sửa code.
3. Commit git sau mỗi tính năng chạy ổn.
4. Gửi lỗi cụ thể: thông báo lỗi PHP, ảnh chụp màn hình.
5. Cập nhật `CLAUDE.md` khi có quy ước mới; luôn tự kiểm tra lại form, email, quyền truy cập.

## 6. Chi phí tham khảo (năm)
| Hạng mục | Ước tính |
|---|---|
| Claude Pro/Max (thời gian phát triển) | ~20–100 USD/tháng |
| Tên miền .vn | ~750.000 – 1.000.000 đ |
| Hosting PHP/MySQL tại Việt Nam | ~1.500.000 – 4.000.000 đ |
| Email tên miền | 0 – 2.000.000 đ/người |
| XAMPP, VS Code, PHP, MySQL | Miễn phí |

## 7. Checklist bàn giao
- [ ] Website chạy trên XAMPP, CSDL đã import
- [ ] Thông tin liên hệ thật, danh mục sản phẩm & hãng đúng thực tế, logo thật
- [ ] Form báo giá lưu DB + gửi email, đã đổi mật khẩu quản trị
- [ ] Ảnh thật, nội dung giới thiệu được công ty duyệt
- [ ] Lên hosting, SSL, email tên miền, backup, Search Console + GA4
