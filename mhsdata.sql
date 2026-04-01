-- =============================================
-- DATABASE: SIMAKA - Sistem Data Mahasiswa
-- Jalankan di phpMyAdmin > Impor
-- =============================================

CREATE DATABASE IF NOT EXISTS db_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_mahasiswa;

-- Tabel users (login)
CREATE TABLE IF NOT EXISTS tb_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO tb_users (username, `password`, nama_lengkap) VALUES
('admin', MD5('admin123'), 'Administrator');

-- Tabel jurusan
CREATE TABLE IF NOT EXISTS akademik_jurusan (
    id_jurusan INT(2) AUTO_INCREMENT PRIMARY KEY,
    nama_jurusan VARCHAR(100) NOT NULL
);
INSERT INTO akademik_jurusan (nama_jurusan) VALUES
('Teknik'),
('Ilmu Komputer'),
('Ekonomi'),
('Hukum'),
('Kedokteran');

-- Tabel prodi
CREATE TABLE IF NOT EXISTS akademik_prodi (
    id_prodi INT(2) AUTO_INCREMENT PRIMARY KEY,
    nama_prodi VARCHAR(40) NOT NULL,
    id_jurusan INT(2) NOT NULL,
    FOREIGN KEY (id_jurusan) REFERENCES akademik_jurusan(id_jurusan)
);
INSERT INTO akademik_prodi (nama_prodi, id_jurusan) VALUES
('Teknik Informatika', 1),
('Teknik Sipil', 1),
('Teknik Elektro', 1),
('Sistem Informasi', 2),
('Ilmu Komputer', 2),
('Manajemen Informatika', 2),
('Manajemen', 3),
('Akuntansi', 3),
('Ilmu Hukum', 4),
('Pendidikan Dokter', 5);

-- Tabel mahasiswa
CREATE TABLE IF NOT EXISTS akademik_mahasiswa (
    nim VARCHAR(9) PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    tgl_lahir DATE,
    alamat VARCHAR(150),
    agama VARCHAR(1) COMMENT 'I=Islam, K=Kristen, H=Hindu, B=Buddha, P=Protestan, L=Lainnya',
    kelamin VARCHAR(1) COMMENT 'L=Laki-laki, P=Perempuan',
    no_hp VARCHAR(15),
    email VARCHAR(100),
    id_prodi INT(2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_prodi) REFERENCES akademik_prodi(id_prodi)
);
INSERT INTO akademik_mahasiswa (nim, nama, tgl_lahir, alamat, agama, kelamin, no_hp, email, id_prodi) VALUES
('202100001', 'Ahmad Fauzi', '2003-05-12', 'Jl. Merdeka No. 10, Jakarta', 'I', 'L', '081234567890', 'ahmad@email.com', 1),
('202100002', 'Sari Dewi', '2002-11-20', 'Jl. Sudirman No. 5, Bandung', 'I', 'P', '082345678901', 'sari@email.com', 4),
('202100003', 'Budi Santoso', '2003-03-08', 'Jl. Gatot Subroto No. 3, Surabaya', 'K', 'L', '083456789012', 'budi@email.com', 1),
('202200001', 'Rina Marlina', '2004-07-15', 'Jl. Pahlawan No. 7, Medan', 'I', 'P', '084567890123', 'rina@email.com', 6),
('202200002', 'Doni Prasetyo', '2004-01-25', 'Jl. Diponegoro No. 2, Yogyakarta', 'I', 'L', '085678901234', 'doni@email.com', 4);
