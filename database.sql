-- ============================================
-- Gelir-Gider Takip Uygulamasi Veritabani
-- ============================================

-- Veritabanini olustur
CREATE DATABASE IF NOT EXISTS gelir_gider CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gelir_gider;

-- ============================================
-- 1. Users Tablosu (Kullanicilar)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. Transactions Tablosu (Gelir-Gider Islemleri)
-- ============================================
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('income', 'expense') NOT NULL COMMENT 'income: gelir, expense: gider',
    category VARCHAR(50) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    description TEXT,
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. Notes Tablosu (Notlar)
-- ============================================
CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    note_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Mevcut Veritabani Icin Guncelleme (ALTER)
-- ============================================
-- Eger tablo zaten varsa bu komutu calistirin:
-- ALTER TABLE transactions ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL;

-- ============================================
-- 4. Categories Tablosu (Kategoriler - Opsiyonel)
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    type ENUM('income', 'expense') NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-tag',
    color VARCHAR(20) DEFAULT '#3498db',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Varsayilan kategorileri ekle
INSERT INTO categories (name, type, icon, color) VALUES
-- Gelir Kategorileri
('Maas', 'income', 'fa-money-bill-wave', '#27ae60'),
('Freelance', 'income', 'fa-laptop-code', '#2980b9'),
('Yatirim', 'income', 'fa-chart-line', '#8e44ad'),
('Hediye', 'income', 'fa-gift', '#e74c3c'),
('Diger Gelir', 'income', 'fa-plus-circle', '#95a5a6'),
-- Gider Kategorileri
('Yemek', 'expense', 'fa-utensils', '#e67e22'),
('Fatura', 'expense', 'fa-file-invoice', '#c0392b'),
('Ulasim', 'expense', 'fa-car', '#7f8c8d'),
('Alisveris', 'expense', 'fa-shopping-cart', '#9b59b6'),
('Saglik', 'expense', 'fa-heartbeat', '#e74c3c'),
('Eglence', 'expense', 'fa-gamepad', '#f39c12'),
('Egitim', 'expense', 'fa-graduation-cap', '#3498db'),
('Diger Gider', 'expense', 'fa-minus-circle', '#95a5a6');

-- ============================================
-- Indexler (Performans icin)
-- ============================================
CREATE INDEX idx_transactions_user_id ON transactions(user_id);
CREATE INDEX idx_transactions_type ON transactions(type);
CREATE INDEX idx_transactions_date ON transactions(transaction_date);
CREATE INDEX idx_transactions_category ON transactions(category);
CREATE INDEX idx_notes_user_id ON notes(user_id);
