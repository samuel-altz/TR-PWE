-- ============================================================
-- Database: db_sewa_camping
-- Tabel   : peralatan, penyewa, transaksi_sewa
-- Cocok untuk MySQL 8 / MariaDB 10.2+ (CHECK constraint)
-- Cara import: mysql -u root -p < db_sewa_camping.sql
-- ============================================================

DROP DATABASE IF EXISTS db_sewa_camping;
CREATE DATABASE db_sewa_camping
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE db_sewa_camping;

-- ------------------------------------------------------------
-- 1. Tabel peralatan
-- ------------------------------------------------------------
CREATE TABLE peralatan (
  id_alat        INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nama_alat      VARCHAR(100)  NOT NULL,
  kategori       VARCHAR(50)   NOT NULL,
  stok_total     INT UNSIGNED  NOT NULL DEFAULT 0,
  stok_tersedia  INT UNSIGNED  NOT NULL DEFAULT 0,
  harga_per_hari DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id_alat),
  CONSTRAINT chk_stok_tersedia CHECK (stok_tersedia <= stok_total),
  CONSTRAINT chk_harga_alat    CHECK (harga_per_hari >= 0)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. Tabel penyewa
-- ------------------------------------------------------------
CREATE TABLE penyewa (
  id_penyewa   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama         VARCHAR(100) NOT NULL,
  no_telp      VARCHAR(20)  NOT NULL,
  alamat       VARCHAR(255) NOT NULL,
  no_identitas VARCHAR(20)  NOT NULL,
  PRIMARY KEY (id_penyewa),
  UNIQUE KEY uq_no_identitas (no_identitas)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. Tabel transaksi_sewa
--    Relasi: peralatan 1 - N transaksi_sewa
--            penyewa   1 - N transaksi_sewa
-- ------------------------------------------------------------
CREATE TABLE transaksi_sewa (
  id_transaksi        INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  id_alat             INT UNSIGNED  NOT NULL,
  id_penyewa          INT UNSIGNED  NOT NULL,
  jumlah              INT UNSIGNED  NOT NULL,
  tgl_sewa            DATE          NOT NULL,
  tgl_kembali_rencana DATE          NOT NULL,
  tgl_kembali_aktual  DATE          NULL DEFAULT NULL,
  total_biaya         DECIMAL(12,2) NOT NULL DEFAULT 0,
  denda               DECIMAL(12,2) NOT NULL DEFAULT 0,
  status              ENUM('disewa','dikembalikan') NOT NULL DEFAULT 'disewa',
  PRIMARY KEY (id_transaksi),
  KEY idx_transaksi_alat (id_alat),
  KEY idx_transaksi_penyewa (id_penyewa),
  CONSTRAINT fk_transaksi_alat
    FOREIGN KEY (id_alat) REFERENCES peralatan (id_alat)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_penyewa
    FOREIGN KEY (id_penyewa) REFERENCES penyewa (id_penyewa)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_jumlah  CHECK (jumlah > 0),
  CONSTRAINT chk_tanggal CHECK (tgl_kembali_rencana >= tgl_sewa)
) ENGINE=InnoDB;

-- ============================================================
-- DATA DUMMY
-- ============================================================

INSERT INTO peralatan (nama_alat, kategori, stok_total, stok_tersedia, harga_per_hari) VALUES
('Tenda Dome 4 Orang', 'Tenda',              10,  9, 50000),
('Sleeping Bag',       'Perlengkapan Tidur', 15, 15, 15000),
('Carrier 60L',        'Tas',                 8,  6, 25000),
('Kompor Portable',    'Alat Masak',          6,  6, 15000),
('Matras',             'Perlengkapan Tidur', 20, 20, 10000);

INSERT INTO penyewa (nama, no_telp, alamat, no_identitas) VALUES
('Budi Santoso',   '081234567801', 'Jl. Diponegoro No. 12, Salatiga',   '3322010101010001'),
('Siti Rahmawati', '081234567802', 'Jl. Osamaliki No. 5, Salatiga',     '3322010202020002'),
('Andi Pratama',   '081234567803', 'Jl. Jenderal Sudirman No. 8, Salatiga', '3322010303030003');

-- Transaksi 1 & 2 sudah dikembalikan (2 sempat telat 2 hari, denda 10.000/hari)
-- Transaksi 3 & 4 masih disewa, jadi stok_tersedia di atas sudah dikurangi
INSERT INTO transaksi_sewa
  (id_alat, id_penyewa, jumlah, tgl_sewa, tgl_kembali_rencana, tgl_kembali_aktual, total_biaya, denda, status)
VALUES
(1, 1, 2, '2026-11-20', '2026-11-23', '2026-11-23', 300000, 0,     'dikembalikan'),
(2, 2, 3, '2026-11-21', '2026-11-24', '2026-11-26', 135000, 20000, 'dikembalikan'),
(3, 3, 2, '2026-11-25', '2026-11-28', NULL,         150000, 0,     'disewa'),
(1, 1, 1, '2026-11-26', '2026-11-29', NULL,         150000, 0,     'disewa');

-- ============================================================
-- QUERY CONTOH (buat ngecek, boleh dihapus)
-- ============================================================

-- Riwayat sewa lengkap (JOIN tiga tabel)
-- SELECT t.id_transaksi, p.nama AS penyewa, a.nama_alat, t.jumlah,
--        t.tgl_sewa, t.tgl_kembali_rencana, t.tgl_kembali_aktual,
--        t.total_biaya, t.denda, t.status
-- FROM transaksi_sewa t
-- JOIN penyewa p   ON p.id_penyewa = t.id_penyewa
-- JOIN peralatan a ON a.id_alat    = t.id_alat
-- ORDER BY t.id_transaksi DESC;

-- Transaksi yang belum dikembalikan dan sudah lewat batas
-- SELECT * FROM transaksi_sewa
-- WHERE status = 'disewa' AND tgl_kembali_rencana < CURDATE();
