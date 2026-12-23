-- CSDL website R&Y VINA – import bằng phpMyAdmin (XAMPP)
-- http://localhost/phpmyadmin → tab "Nhập" (Import) → chọn file này → Thực hiện

CREATE DATABASE IF NOT EXISTS ryvina_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ryvina_db;

CREATE TABLE IF NOT EXISTS quote_requests (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(120) NOT NULL,
    company     VARCHAR(200) NULL,
    phone       VARCHAR(20)  NOT NULL,
    email       VARCHAR(190) NULL,
    product     VARCHAR(255) NULL,
    quantity    VARCHAR(100) NULL,
    message     TEXT NULL,
    lang        CHAR(2) NOT NULL DEFAULT 'vi',
    status      ENUM('new','processing','quoted','closed') NOT NULL DEFAULT 'new',
    ip          VARCHAR(45) NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- NÂNG CẤP: nếu đã import bản cũ (chưa có song ngữ), chạy thêm lệnh sau:
-- ALTER TABLE quote_requests ADD COLUMN lang CHAR(2) NOT NULL DEFAULT 'vi' AFTER message;

-- Các bảng của trang quản trị (admin_users, admin_log, admin_settings, quotes) tự được tạo khi mở /admin lần đầu.
