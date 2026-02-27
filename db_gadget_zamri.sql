CREATE DATABASE IF NOT EXISTS db_gadget_zamri;
USE db_gadget_zamri;

-- Tabel Users (Login)
CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);

-- Tabel Merk
CREATE TABLE IF NOT EXISTS merk (
  id_merk INT AUTO_INCREMENT PRIMARY KEY,
  nama_merk VARCHAR(100) NOT NULL
);

-- Tabel Produk (Tabel Utama)
CREATE TABLE IF NOT EXISTS produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  id_merk INT NOT NULL,
  nama_produk VARCHAR(150) NOT NULL,
  harga INT NOT NULL CHECK (harga >= 0),
  stok INT NOT NULL CHECK (stok >= 0),
  foto_produk VARCHAR(255) NOT NULL,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (id_merk) REFERENCES merk(id_merk) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Insert dummy admin user (password: admin123)
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$Y1rVnL8P1N9z7v8k1rZ/AeyI0H3T.Bf5oJ7/R2qj0O4sL.V3.n4M6');

-- Insert seed data for kategori and merk
INSERT INTO kategori (nama_kategori) VALUES ('Smartphone'), ('Laptop'), ('Tablet'), ('Smartwatch');
INSERT INTO merk (nama_merk) VALUES ('Apple'), ('Samsung'), ('Asus'), ('Xiaomi'), ('Lenovo');
