CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    edisi VARCHAR(30) NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

INSERT INTO buku (judul, penulis, penerbit, edisi, stok) VALUES
('Pemrograman Web dengan PHP', 'Budi Raharjo', 'Informatika', 'Edisi 3', 5),
('Basis Data Lanjut', 'Abdul Kadir', 'Andi', 'Edisi 2', 3),
('Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 'Edisi 1', 7);

-- Tabel untuk login & register
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
