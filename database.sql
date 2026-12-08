CREATE DATABASE IF NOT EXISTS lab10web
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10web;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    category_id INT NOT NULL,
    status ENUM('Draft','Publikasi') NOT NULL DEFAULT 'Draft',
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_articles_categories
      FOREIGN KEY (category_id) REFERENCES categories(id)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO categories (nama) VALUES
('Teknologi'), ('Pendidikan'), ('Kegiatan Kampus');

-- Jika tabel users sudah ada dari percobaan sebelumnya, periksa kolomnya
-- sebelum menjalankan ALTER TABLE. Jangan menyimpan password asli.
