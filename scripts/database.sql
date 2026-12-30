-- SADAF - Moliyaviy Xarajatlar Boshqaruv Tizimi
-- Database: nazirjon
-- OpenServer uchun MySQL

CREATE DATABASE IF NOT EXISTS nazirjon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nazirjon;

-- Foydalanuvchilar jadvali
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Kategoriyalar jadvali
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-tag',
    color VARCHAR(20) DEFAULT '#6366f1'
) ENGINE=InnoDB;

-- Xarajatlar jadvali
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    note TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Daromadlar jadvali qo'shildi
-- Daromad kategoriyalari jadvali
CREATE TABLE IF NOT EXISTS income_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-money-bill',
    color VARCHAR(20) DEFAULT '#22c55e'
) ENGINE=InnoDB;

-- Daromadlar jadvali
CREATE TABLE IF NOT EXISTS incomes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    note TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES income_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Default kategoriyalar (xarajat uchun)
INSERT INTO categories (name, icon, color) VALUES
('Oziq-ovqat', 'fa-utensils', '#22c55e'),
('Transport', 'fa-car', '#3b82f6'),
('Uy-joy', 'fa-home', '#f59e0b'),
('Sog\'liq', 'fa-heart-pulse', '#ef4444'),
('Ta\'lim', 'fa-graduation-cap', '#8b5cf6'),
('Ko\'ngilochar', 'fa-gamepad', '#ec4899'),
('Kiyim', 'fa-shirt', '#06b6d4'),
('Kommunal', 'fa-bolt', '#f97316'),
('Boshqa', 'fa-ellipsis', '#64748b');

-- Default daromad kategoriyalari qo'shildi
INSERT INTO income_categories (name, icon, color) VALUES
('Maosh', 'fa-briefcase', '#22c55e'),
('Freelance', 'fa-laptop', '#3b82f6'),
('Investitsiya', 'fa-chart-line', '#8b5cf6'),
('Sovg\'a', 'fa-gift', '#ec4899'),
('Ijara', 'fa-building', '#f59e0b'),
('Bonus', 'fa-star', '#06b6d4'),
('Boshqa daromad', 'fa-coins', '#64748b');

-- Namuna daromadlar (test uchun user_id=1 bo'lishi kerak)
-- Bu qatorlarni faqat test uchun ishlating, haqiqiy foydalanuvchi ro'yxatdan o'tgandan keyin
-- INSERT INTO incomes (user_id, category_id, amount, note, created_at) VALUES
-- (1, 1, 5000000, 'Yanvar oyi maoshi', DATE_SUB(NOW(), INTERVAL 25 DAY)),
-- (1, 1, 5000000, 'Fevral oyi maoshi', DATE_SUB(NOW(), INTERVAL 5 DAY)),
-- (1, 2, 1500000, 'Veb-sayt loyihasi', DATE_SUB(NOW(), INTERVAL 10 DAY)),
-- (1, 3, 800000, 'Aksiyalardan daromad', DATE_SUB(NOW(), INTERVAL 15 DAY)),
-- (1, 6, 500000, 'Yillik bonus', DATE_SUB(NOW(), INTERVAL 3 DAY)),
-- (1, 4, 200000, 'Tug\'ilgan kun sovg\'asi', DATE_SUB(NOW(), INTERVAL 7 DAY));
