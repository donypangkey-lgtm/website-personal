-- Database kotamabito_raya
CREATE DATABASE IF NOT EXISTS kotamabito_raya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kotamabito_raya;

DROP TABLE IF EXISTS admin;
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

DROP TABLE IF EXISTS produk;
CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(200) NOT NULL,
  deskripsi TEXT,
  harga INT DEFAULT 0,
  gambar VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produk (nama_produk, deskripsi, harga, gambar) VALUES
('Regulator Tekanan Tinggi', 'Regulator untuk industri, kualitas tinggi.', 250000, 'regulator1.jpg'),
('Selang Gas Premium 1.5m', 'Selang gas tahan panas, anti bocor.', 60000, 'selang1.jpg');
