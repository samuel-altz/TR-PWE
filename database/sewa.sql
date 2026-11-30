DROP DATABASE IF EXISTS db_sewa_camping;
CREATE DATABASE db_sewa_camping
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE db_sewa_camping;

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

CREATE TABLE penyewa (
  id_penyewa   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama         VARCHAR(100) NOT NULL,
  no_telp      VARCHAR(20)  NOT NULL,
  alamat       VARCHAR(255) NOT NULL,
  no_identitas VARCHAR(20)  NOT NULL,
  PRIMARY KEY (id_penyewa),
  UNIQUE KEY uq_no_identitas (no_identitas)
) ENGINE=InnoDB;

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
