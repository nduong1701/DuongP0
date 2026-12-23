<?php
/**
 * CẤU HÌNH WEBSITE R&Y VINA
 * --------------------------------------------------------------
 * Các mục ghi "[CẬP NHẬT]" là thông tin chưa xác minh được từ nguồn
 * công khai – hãy điền thông tin thật trước khi đưa website lên mạng.
 * Mục nào để trống ('') sẽ tự ẩn khỏi giao diện.
 */

return [
    'company' => [
        // Theo đăng ký thuế (masothue.com) – đã đối chiếu tên & MST
        'name_vi'   => 'CÔNG TY TNHH R&Y VINA',
        'name_en'   => 'R&Y VINA CO., LTD',
        'short'     => 'R&Y VINA',
        'tax_code'  => '0108186920',
        'founded'   => '16/03/2018',
        'founded_year' => 2018,
        'representative' => 'LEE JAEJEON',
        // Địa chỉ theo đăng ký thuế – nên đối chiếu lại (tên phường có thể
        // đã thay đổi sau sắp xếp đơn vị hành chính 2025)
        'address'   => "Phòng 0907, Tòa C2 D'Capitale, 119 Trần Duy Hưng, Phường Yên Hòa, Hà Nội",
        'address_en' => "Room 0907, C2 D'Capitale Building, 119 Tran Duy Hung St., Yen Hoa Ward, Hanoi, Vietnam",

        // Thông tin liên hệ: nên nhập ở mục Công ty trong trang quản trị, phần nhập ở đó được ưu tiên hơn file này
        'hotline'   => '',            // ví dụ: '0912 345 678'
        'phone'     => '',            // ví dụ: '024 xxxx xxxx'
        'email'     => '',            // ví dụ: 'sales@ryvina.vn'
        'zalo'      => '',            // số Zalo, ví dụ: '0912345678'
        'facebook'  => 'https://www.facebook.com/rnyvina',
        'working_hours' => 'Thứ 2 – Thứ 6: 8:00 – 17:30 | Thứ 7: 8:00 – 12:00', // [CẬP NHẬT]
        'working_hours_en' => 'Mon – Fri: 8:00 – 17:30 | Sat: 8:00 – 12:00',

        // Nhúng Google Maps: Google Maps → Chia sẻ → Nhúng bản đồ → copy src
        'map_embed' => 'https://maps.google.com/maps?q=119%20Tr%E1%BA%A7n%20Duy%20H%C6%B0ng%2C%20C%E1%BA%A7u%20Gi%E1%BA%A5y%2C%20H%C3%A0%20N%E1%BB%99i&output=embed',
    ],

    // Kết nối CSDL – mặc định cho XAMPP (MySQL/MariaDB, user root, không mật khẩu)
    'db' => [
        'driver'   => 'mysql',        // 'mysql' (XAMPP) hoặc 'sqlite' (chạy thử không cần MySQL)
        'host'     => '127.0.0.1',
        'port'     => 3306,
        'name'     => 'ryvina_db',
        'user'     => 'root',
        'pass'     => '',
        'sqlite_path' => __DIR__ . '/data/ryvina.sqlite',
    ],

    // Trang quản trị: /admin. Tài khoản dưới đây chỉ dùng cho LẦN ĐĂNG NHẬP ĐẦU TIÊN,
    // để tạo tài khoản riêng của bạn; sau đó thêm người ở mục Tài khoản trong trang quản trị.
    // Mật khẩu mặc định RyVina@2026 chỉ dùng được trên máy chạy XAMPP. Trước khi đưa lên
    // hosting phải đổi: tạo hash mới tại http://localhost/ryvina/admin/hash.php
    'admin' => [
        'username'      => 'admin',
        'password_hash' => '$2y$10$.BlA1uX38azAWyAjx0qem.FUTC2dXP2OtCB5/gS5FZT7JFVOy/oyu',
    ],

    // Email nhận thông báo khi có yêu cầu báo giá (cần cấu hình sendmail
    // trong XAMPP hoặc SMTP trên hosting). Để trống = chỉ lưu vào CSDL.
    'notify_email' => '',
];
