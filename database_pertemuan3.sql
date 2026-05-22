-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS db_praktikum
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_praktikum;

-- 2. Tabel Kategori
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 3. Tabel Buku
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(20) UNIQUE NOT NULL,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(150) NOT NULL,
    penerbit VARCHAR(150),
    tahun YEAR,
    isbn VARCHAR(20),
    deskripsi TEXT,
    stok INT UNSIGNED DEFAULT 0,
    kategori_id INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- 4. Data Kategori
INSERT INTO kategori (id, nama, deskripsi) VALUES
(1, 'Software Engineering', 'Best practice pemrograman dan desain sistem'),
(2, 'Computer Science', 'Teori dasar komputer, algoritma, dan jaringan'),
(3, 'Database Management', 'SQL, desain database, dan manajemen data'),
(4, 'Sastra Klasik Indonesia', 'Karya sastra legendaris era Balai Pustaka'),
(5, 'Fiksi Populer Indonesia', 'Novel kontemporer dan fiksi modern terlaris'),
(6, 'Fiksi Sejarah & Sosial', 'Novel berlatar peristiwa sejarah Indonesia'),
(7, 'Filsafat & Pemikiran', 'Ideologi, filsafat, dan pemikiran tokoh bangsa'),
(8, 'Biografi & Memoar', 'Catatan hidup dan perjuangan tokoh Indonesia');

-- 5. Data Buku
INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun, isbn, stok, kategori_id) VALUES
-- SE: Software Engineering (ID 1)
('SE-001', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '978-0132350884', 5, 1),
('SE-002', 'Design Patterns', 'Gang of Four', 'Addison-Wesley', 1994, '978-0201633610', 3, 1),
('SE-003', 'The Pragmatic Programmer', 'Hunt & Thomas', 'Addison-Wesley', 2019, '978-0135957059', 4, 1),
-- CS: Computer Science (ID 2)
('CS-001', 'Computer Networks', 'Andrew Tanenbaum', 'Prentice Hall', 2010, '978-0132126953', 2, 2),
('CS-002', 'Introduction to Algorithms', 'Cormen et al', 'MIT Press', 2009, '978-0262033848', 3, 2),
-- DB: Database Management (ID 3)
('DB-001', 'Database System Concepts', 'Silberschatz et al', 'McGraw-Hill', 2019, '978-0078022159', 6, 3),
-- SK: Sastra Klasik (ID 4)
('SK-001', 'Tenggelamnya Kapal Van der Wijck', 'Hamka', 'Bulan Bintang', 1938, '978-9794180556', 5, 4),
('SK-002', 'Sitti Nurbaya', 'Marah Rusli', 'Balai Pustaka', 1922, '978-9794071670', 3, 4),
('SK-003', 'Salah Asuhan', 'Abdoel Moeis', 'Balai Pustaka', 1928, '978-9794070628', 4, 4),
('SK-004', 'Robohnya Surau Kami', 'A.A. Navis', 'Gramedia', 1956, '978-9792261271', 6, 4),
('SK-005', 'Atheis', 'Achdiat K. Mihardja', 'Balai Pustaka', 1949, '978-9794071854', 3, 4),
('SK-006', 'Para Priyayi', 'Umar Kayam', 'Gramedia', 1991, '978-9794033326', 4, 4),
-- FP: Fiksi Populer (ID 5)
('FP-001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, '978-9791227001', 15, 5),
('FP-002', 'Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, '978-9791227827', 10, 5),
('FP-003', 'Hujan', 'Tere Liye', 'Gramedia', 2016, '978-6020324784', 12, 5),
('FP-004', 'Bumi', 'Tere Liye', 'Gramedia', 2014, '978-6020301129', 20, 5),
('FP-005', 'Negeri 5 Menara', 'A. Fuadi', 'Gramedia', 2009, '978-9792248197', 9, 5),
('FP-006', 'Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006, '978-9791227063', 7, 5),
('FP-007', 'Filosofi Kopi', 'Dee Lestari', 'Truedee', 2006, '978-9799624544', 6, 5),
-- FS: Fiksi Sejarah (ID 6)
('FS-001', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, '978-9799731234', 10, 6),
('FS-002', 'Anak Semua Bangsa', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, '978-9799731241', 5, 6),
('FS-003', 'Laut Bercerita', 'Leila S. Chudori', 'KPG', 2017, '978-6024246976', 15, 6),
('FS-004', 'Pulang', 'Leila S. Chudori', 'KPG', 2012, '978-9799105127', 8, 6),
('FS-005', 'Gadis Kretek', 'Ratih Kumala', 'Gramedia', 2012, '978-9792281415', 12, 6),
('FS-006', 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', 2002, '978-9792200317', 7, 6),
('FS-007', 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Gramedia', 1982, '978-9792277289', 8, 6),
-- FL: Filsafat & Pemikiran (ID 7)
('FL-001', 'Madilog', 'Tan Malaka', 'Pusaka Bahasa', 1943, '978-6023001001', 5, 7),
('FL-002', 'Manusia Indonesia', 'Mochtar Lubis', 'Yayasan Obor', 1977, '978-9794610464', 4, 7),
-- BM: Biografi & Memoar (ID 8)
('BM-001', 'Catatan Seorang Demonstran', 'Soe Hok Gie', 'LP3ES', 1983, '978-9798391163', 6, 8),
('BM-002', 'Habis Gelap Terbitlah Terang', 'R.A. Kartini', 'Balai Pustaka', 1911, '978-9794070734', 4, 8),
('BM-003', 'Bung Karno: Penyambung Lidah Rakyat', 'Cindy Adams', 'Yayasan Bung Karno', 1965, '978-9799110329', 10, 8);
