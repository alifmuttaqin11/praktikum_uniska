-- Pertemuan 4: Tabel Users untuk Autentikasi
USE db_praktikum;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas', 'anggota') DEFAULT 'anggota',
    aktif TINYINT(1) DEFAULT 1 COMMENT '1=aktif, 0=dinonaktifkan',
    last_login DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data user awal (password sudah di-hash dengan bcrypt)
-- Password untuk semua user: password123
INSERT INTO users (username, email, password, nama_lengkap, role) VALUES
('admin', 'admin@perpus.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('petugas1', 'petugas@perpus.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petugas Perpustakaan', 'petugas'),
('anggota1', 'anggota@perpus.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Anggota Biasa', 'anggota');
