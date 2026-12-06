CREATE DATABASE IF NOT EXISTS db_prestasi_siswa;
USE db_prestasi_siswa;

CREATE TABLE IF NOT EXISTS tb_admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

INSERT INTO tb_admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator SMKN 1 Purwosari');
-- Password default: password

CREATE TABLE IF NOT EXISTS tb_prestasi (
    id_prestasi INT AUTO_INCREMENT PRIMARY KEY,
    nama_siswa VARCHAR(100) NOT NULL,
    kelas VARCHAR(30) NOT NULL,
    prestasi VARCHAR(150) NOT NULL,
    tingkat ENUM('Sekolah', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional') NOT NULL,
    tahun YEAR NOT NULL,
    keterangan TEXT
);

INSERT INTO tb_prestasi (nama_siswa, kelas, prestasi, tingkat, tahun, keterangan) VALUES
('Novi Nur Mumtazah', 'XI RPL 1', 'Juara 1 Kompetisi Sains dan Matematika (AKSIOMA)', 'Nasional', 2025, 'Medali Emas Bidang Matematika & Sains'),
('Ahmad Fauzi', 'XI RPL 2', 'Juara 2 LKS Web Technologies', 'Kabupaten/Kota', 2026, 'Perwakilan Lomba Kompetensi Siswa Kab. Pasuruan'),
('Siti Aisyah', 'X RPL 1', 'Juara 1 Desain Poster Digital', 'Provinsi', 2026, 'Festival Lomba Seni Siswa Nasional (FLS2N)'),
('Budi Santoso', 'XII RPL 1', 'Juara 3 Hackathon Aplikasi Pelajar', 'Nasional', 2025, 'Pengembangan Aplikasi Edukasi Berbasis Web'),
('Dewi Lestari', 'XI RPL 1', 'Juara 1 Olimpiade Bahasa Inggris', 'Kabupaten/Kota', 2026, 'Lomba Debat dan Pidato Bahasa Inggris');
