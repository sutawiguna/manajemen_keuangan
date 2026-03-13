-- Membuat database manajemen_keuangan
CREATE DATABASE IF NOT EXISTS manajemen_keuangan;
USE manajemen_keuangan;

-- Membuat tabel anggaran
CREATE TABLE anggaran (
    id_anggaran INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT(11),
    jenis_anggaran VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    tgl_anggaran DATETIME DEFAULT CURRENT_TIMESTAMP,
    periode DATE NOT NULL,
    deskripsi TEXT CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL
);

-- Membuat tabel laporan_keuangan
CREATE TABLE laporan_keuangan (
    id_laporan INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT(11) DEFAULT NULL,
    kategori VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
    deskripsi TEXT CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
    jumlah DECIMAL(65,2) DEFAULT NULL,
    tanggal DATE DEFAULT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
);

-- Membuat tabel pengguna
CREATE TABLE pengguna (
    id_pengguna INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_pengguna VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    email VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    password VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
);

-- Membuat tabel transaksi
CREATE TABLE transaksi (
    id_transaksi INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_pengguna INT(11) NOT NULL,
    tgl_transaksi DATE NOT NULL,
    jenis_transaksi ENUM('Pemasukan', 'Pengeluaran') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    nominal DECIMAL(65,2) NOT NULL,
    deskripsi TEXT CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
);
