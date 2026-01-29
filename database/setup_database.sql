-- Tạo database interior_shop
CREATE DATABASE IF NOT EXISTS interior_shop;

-- Sử dụng database
USE interior_shop;

-- Xóa bảng nếu đã tồn tại (cẩn thận với lệnh này!)
-- DROP TABLE IF EXISTS users;

-- Tạo bảng users
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    gender ENUM('male', 'female', 'other') DEFAULT NULL,
    birth_date DATE DEFAULT NULL,
    address TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kiểm tra bảng đã tạo thành công
SHOW TABLES;

-- Xem cấu trúc bảng users
DESCRIBE users;
