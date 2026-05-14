-- =====================================================================
-- FILE SQL: Buat database dan tabel mahasiswa
-- Jalankan di phpMyAdmin atau MySQL CLI
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_mahasiswa;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL
);

-- Data contoh untuk testing
INSERT INTO mahasiswa (nama, prodi) VALUES
('Faiz Zulehatul',   'Informatika'),
('Siti Rahayu',    'Sistem Informasi'),
('Andi Wijaya',    'Teknik Elektro');
