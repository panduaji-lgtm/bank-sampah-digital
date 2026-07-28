CREATE DATABASE IF NOT EXISTS bank_sampah_db;
USE bank_sampah_db;

CREATE TABLE IF NOT EXISTS pengajuan_sampah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_warga VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    jenis_sampah VARCHAR(50) NOT NULL,
    estimasi_berat FLOAT NOT NULL,
    catatan TEXT,
    status ENUM('Pending', 'Diproses', 'Selesai') DEFAULT 'Pending',
    tanggal_pengajuan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);