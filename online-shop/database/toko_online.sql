CREATE DATABASE toko_online_uts CHARACTER SET utf8mb4;
USE toko_online_uts;

CREATE TABLE brand (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_brand VARCHAR(100) NOT NULL
);
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);
CREATE TABLE ukuran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_ukuran VARCHAR(100) NOT NULL
);
CREATE TABLE warna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_warna VARCHAR(100) NOT NULL
);
CREATE TABLE distributor (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_distributor VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  alamat VARCHAR(255) NOT NULL
);
CREATE TABLE toko (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_toko VARCHAR(100) NOT NULL,
  alamat VARCHAR(255) NOT NULL
);
CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(150) NOT NULL,
  kategori_id INT NOT NULL,
  brand_id INT NOT NULL,
  ukuran_id INT NOT NULL,
  warna_id INT NOT NULL,
  distributor_id INT NOT NULL,
  toko_id INT NOT NULL,
  harga INT UNSIGNED NOT NULL,
  stok INT UNSIGNED NOT NULL,
  gambar VARCHAR(100) NOT NULL DEFAULT '',
  FOREIGN KEY (kategori_id) REFERENCES kategori(id),
  FOREIGN KEY (brand_id) REFERENCES brand(id),
  FOREIGN KEY (ukuran_id) REFERENCES ukuran(id),
  FOREIGN KEY (warna_id) REFERENCES warna(id),
  FOREIGN KEY (distributor_id) REFERENCES distributor(id),
  FOREIGN KEY (toko_id) REFERENCES toko(id)
);
CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_pembeli VARCHAR(100) NOT NULL,
  produk_id INT NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  pembayaran VARCHAR(20) NOT NULL,
  status VARCHAR(20) NOT NULL,
  FOREIGN KEY (produk_id) REFERENCES produk(id)
);

INSERT INTO brand (nama_brand) VALUES ('Brand A'), ('Brand B');
INSERT INTO kategori (nama_kategori) VALUES ('Kaos'), ('Celana'), ('Jaket');
INSERT INTO ukuran (nama_ukuran) VALUES ('S'), ('M'), ('L'), ('XL');
INSERT INTO warna (nama_warna) VALUES ('Hitam'), ('Putih'), ('Biru');
INSERT INTO distributor (nama_distributor, telepon, alamat) VALUES ('Distributor Contoh', '081200000000', 'Jakarta');
INSERT INTO toko (nama_toko, alamat) VALUES ('Toko Contoh', 'Jakarta');
-- Akun demo: admin / admin123
INSERT INTO user (nama, username, password) VALUES ('Administrator', 'admin', '$2y$10$h2Cx0uOLMkONYn3gs1yZF.C67HuPI8pI5rxClJQJP/7drBG.xWpP.');
