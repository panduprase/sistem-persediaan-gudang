CREATE DATABASE IF NOT EXISTS db_gudang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_gudang;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE supplier (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NULL,
  alamat TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  kategori_id INT NOT NULL,
  satuan VARCHAR(20) NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  stok_min INT NOT NULL DEFAULT 5,
  harga_beli DECIMAL(12,0) NOT NULL DEFAULT 0,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE barang_masuk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_trx VARCHAR(30) NOT NULL UNIQUE,
  tanggal DATE NOT NULL,
  supplier_id INT NULL,
  barang_id INT NOT NULL,
  qty INT NOT NULL,
  harga DECIMAL(12,0) NOT NULL DEFAULT 0,
  keterangan VARCHAR(255) NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE SET NULL,
  FOREIGN KEY (barang_id) REFERENCES barang(id)
) ENGINE=InnoDB;

CREATE TABLE barang_keluar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_trx VARCHAR(30) NOT NULL UNIQUE,
  tanggal DATE NOT NULL,
  barang_id INT NOT NULL,
  qty INT NOT NULL,
  tujuan VARCHAR(150) NOT NULL,
  keterangan VARCHAR(255) NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (barang_id) REFERENCES barang(id)
) ENGINE=InnoDB;

INSERT INTO users (username, nama, password) VALUES ('admin', 'Administrator', '$2y$12$K3fseJRORIbCmvkGsPugkeajWo2z97LnDRSee6jMM6/g7TYmyspba');
INSERT INTO kategori (nama) VALUES ('Alat Tulis'), ('Elektronik'), ('Bahan Baku'), ('Kemasan');
INSERT INTO supplier (nama, telepon, alamat) VALUES
('PT Sumber Makmur', '021-5550101', 'Jakarta'), ('CV Maju Bersama', '021-5550202', 'Bekasi');
INSERT INTO barang (kode, nama, kategori_id, satuan, stok, stok_min, harga_beli) VALUES
('BRG-001', 'Kertas A4 80gr', 1, 'rim', 40, 10, 48000),
('BRG-002', 'Tinta Printer Hitam', 2, 'botol', 6, 8, 65000),
('BRG-003', 'Kardus Ukuran Sedang', 4, 'pcs', 150, 50, 3500),
('BRG-004', 'Lakban Bening', 4, 'roll', 25, 10, 9000);
