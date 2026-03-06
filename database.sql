-- Database: db_pengaduan_kampus
CREATE DATABASE IF NOT EXISTS db_pengaduan_kampus;
USE db_pengaduan_kampus;

-- 1. Tabel Admin
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- 2. Tabel Kategori
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

-- 3. Tabel Pengaduan
CREATE TABLE pengaduan (
    id_pengaduan INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT,
    isi_pengaduan TEXT NOT NULL,
    status ENUM('Baru', 'Diproses', 'Selesai') DEFAULT 'Baru',
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    bukti VARCHAR(255),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);

-- Insert Default Data
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password
INSERT INTO kategori (nama_kategori) VALUES ('Fasilitas'), ('Akademik'), ('Pelayanan'), ('Keamanan'), ('Lainnya');