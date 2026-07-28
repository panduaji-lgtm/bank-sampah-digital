-- ===================================================
-- DATABASE BANK SAMPAH DIGITAL (SKALA BESAR / ENTERPRISE)
-- ===================================================

CREATE DATABASE IF NOT EXISTS bank_sampah_enterprise;
USE bank_sampah_enterprise;

-- 1. TABEL USERS (Multi-Role: Warga, Driver/Petugas, Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20) UNIQUE NOT NULL,
    alamat TEXT NOT NULL,
    role ENUM('warga', 'driver', 'admin') DEFAULT 'warga',
    saldo DECIMAL(12, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. TABEL KATEGORI SAMPAH & HARGA PER KG
CREATE TABLE IF NOT EXISTS kategori_sampah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    harga_per_kg DECIMAL(10, 2) NOT NULL, -- Harga rupiah per Kg yang didapat warga
    deskripsi TEXT,
    gambar VARCHAR(255)
);

-- Data Awal Kategori & Harga Sampah
INSERT INTO kategori_sampah (nama_kategori, harga_per_kg, deskripsi) VALUES
('Plastik & Botol', 3000.00, 'Botol PET, gelas plastik, dan kemasan plastik tebal'),
('Kertas & Karton', 2000.00, 'Kardus bekas, koran, buku bekas, dan majalah'),
('Minyak Jelantah', 6000.00, 'Minyak goreng bekas pakai yang ditampung botol'),
('Elektronik Bekas', 10000.00, 'Komponen HP, kabel, motherboard, dan peralatan rusak'),
('Pakaian Layak Pakai', 4000.00, 'Baju atau celana bekas yang masih bersih dan layak');

-- 3. TABEL PENGAJUAN PENJEMPUTAN (TRANSAKSI)
CREATE TABLE IF NOT EXISTS transaksi_penjemputan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi VARCHAR(20) UNIQUE NOT NULL, -- Contoh: TRX-20260728-001
    warga_id INT NOT NULL,
    driver_id INT NULL, -- Diisi saat driver mengambil tugas
    kategori_id INT NOT NULL,
    estimasi_berat FLOAT NOT NULL,
    berat_aktual FLOAT NULL, -- Diisi driver setelah ditimbang riil
    total_pendapatan DECIMAL(12, 2) NULL, -- berat_aktual * harga_per_kg
    latitude VARCHAR(50), -- Koordinat GPS untuk Peta
    longitude VARCHAR(50),
    alamat_lengkap TEXT NOT NULL,
    catatan TEXT,
    foto_sampah VARCHAR(255),
    status ENUM('Pending', 'Diterima_Driver', 'Menuju_Lokasi', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
    tanggal_pengajuan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (warga_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategori_sampah(id)
);

-- 4. TABEL PENARIKAN SALDO (PENCAIRAN E-WALLET)
CREATE TABLE IF NOT EXISTS penarikan_saldo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    warga_id INT NOT NULL,
    jumlah_penarikan DECIMAL(12, 2) NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL, -- Contoh: OVO, GoPay, DANA, BCA
    no_rekening_tujuan VARCHAR(50) NOT NULL,
    status ENUM('Pending', 'Disetujui', 'Ditolak') DEFAULT 'Pending',
    tanggal_penarikan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (warga_id) REFERENCES users(id) ON DELETE CASCADE
);