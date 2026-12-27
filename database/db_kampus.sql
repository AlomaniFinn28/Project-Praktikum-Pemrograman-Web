-- Buat dan pilih database
CREATE DATABASE IF NOT EXISTS db_kampus;
USE db_kampus;

-- 1. Tabel Admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert akun admin default (username: admin, pass: 12345678)
INSERT INTO admin (username, password) VALUES ('admin', '12345678');

-- 2. Tabel Fakultas
CREATE TABLE fakultas (
    id_fakultas INT AUTO_INCREMENT PRIMARY KEY,
    nama_fakultas VARCHAR(100) NOT NULL
);

-- 3. Tabel Prodi / Jurusan (Terhubung ke Fakultas)
CREATE TABLE prodi (
    id_prodi INT AUTO_INCREMENT PRIMARY KEY,
    id_fakultas INT NOT NULL,
    nama_prodi VARCHAR(100) NOT NULL,
    jenjang ENUM('S1', 'S2') NOT NULL,
    FOREIGN KEY (id_fakultas) REFERENCES fakultas(id_fakultas) ON DELETE CASCADE
);

-- 4. Tabel Mahasiswa (Terhubung ke Prodi)
CREATE TABLE mahasiswa (
    id_mhs INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    tgl_lahir DATE NOT NULL,
    alamat TEXT NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.png',
    id_prodi INT NOT NULL,
    FOREIGN KEY (id_prodi) REFERENCES prodi(id_prodi) ON DELETE CASCADE
);

-- Data Dummy Awal untuk Fakultas & Prodi
INSERT INTO fakultas (nama_fakultas) VALUES ('Fakultas Ilmu Komputer'), ('Fakultas Ekonomi & Bisnis');
INSERT INTO prodi (id_fakultas, nama_prodi, jenjang) VALUES 
(1, 'Teknik Informatika', 'S1'),
(1, 'Magister Ilmu Komputer', 'S2'),
(2, 'Manajemen', 'S1');