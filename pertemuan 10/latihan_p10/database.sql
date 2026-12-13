CREATE DATABASE IF NOT EXISTS db_perpustakaan
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    tahun CHAR(4) NOT NULL,
    tersedia TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buku_id INT NOT NULL,
    anggota_id INT NOT NULL,
    tgl_pinjam DATE NOT NULL,
    FOREIGN KEY (buku_id) REFERENCES buku(id),
    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS api_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(128) NOT NULL,
    user_id INT NOT NULL,
    expired_at DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO buku (judul, penulis, tahun, tersedia) VALUES
('The Litle Prince', ' Antoine Pe Saint Exupery', '2024', 1),
('The Lost Library', 'Rebecca Stead', '2024', 1),
('Kios Pasar Sore', 'Reda Quadiamo', '2025', 1),
('Filosofi Teras', 'Henry Manampiring', '2018', 1),
('Dilan 1998', 'Pidi Baiq', '2014', 1);

INSERT INTO anggota (nama, email) VALUES
('Alex Bijer', 'alex@example.com'),
('Kadek Nanda', 'nanda@example.com');

-- Username: admin | Password: admin123
INSERT INTO users (username, password) VALUES
('admin', '$2y$12$kkSGBYnoCZF1SndkYxVaDO7hBaba8xnmiOFghyhxp43smwuwTG48W');
