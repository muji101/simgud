CREATE DATABASE db_simgud;
USE db_simgud;
CREATE TABLE users (
  id_user INT(11) AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL
);

-- Password default adalah 'admin123' (menggunakan MD5 untuk kemudahan akademik tingkat dasar)
INSERT INTO users (username, password, nama_lengkap) VALUES 
('admin', MD5('admin123'), 'Administrator Gudang');

CREATE TABLE barang (
  id_barang INT(11) AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(20) NOT NULL,
  nama_barang VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  stok INT(11) NOT NULL,
  harga_satuan DECIMAL(10,2) NOT NULL
);

INSERT INTO barang (kode_barang, nama_barang, kategori, stok, harga_satuan) VALUES 
('BRG001', 'Kertas A4 Sinar Dunia', 'ATK', 100, 45000),
('BRG002', 'Spidol Boardmarker', 'ATK', 50, 8500);