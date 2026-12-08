CREATE DATABASE IF NOT EXISTS `perpustakaan_db`;
USE `perpustakaan_db`;

CREATE TABLE buku (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    penulis VARCHAR(255) NOT NULL,
    edisi VARCHAR(100) NOT NULL DEFAULT 'Edisi ke-1',
    stok INT NOT NULL DEFAULT 0,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL DEFAULT ''
);