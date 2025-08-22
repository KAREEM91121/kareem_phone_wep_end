
-- قاعدة بيانات المتجر
CREATE DATABASE IF NOT EXISTS phone_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phone_store;

-- جدول المنتجات
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(15,0) NOT NULL,
    section VARCHAR(50) NOT NULL,
    image VARCHAR(255) DEFAULT '',
    specs TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- جدول المستخدمين (الإدارة)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- إضافة مستخدم مسؤول
INSERT INTO admin_users (username, password)
VALUES ('admin', MD5('123456'));

-- مثال على منتج
INSERT INTO products (name, price, section, image, specs)
VALUES ('iPhone 16 Pro Max', 3500000, 'الهواتف', 'uploads/iphone16.png', '{"الشاشة":"6.7 بوصة","الكاميرا":"48MP","البطارية":"4323mAh","المعالج":"A17 Bionic"}');
