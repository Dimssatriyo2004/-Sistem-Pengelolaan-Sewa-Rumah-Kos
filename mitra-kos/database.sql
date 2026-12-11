-- Mitra Kos - skema database (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS mitra_kos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mitra_kos;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('pemilik','penyewa') NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pemilik (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nama VARCHAR(100) NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kamar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_kamar VARCHAR(20) NOT NULL UNIQUE,
  harga INT NOT NULL,
  ukuran VARCHAR(30) NULL,
  fasilitas VARCHAR(255) NULL,
  keterangan TEXT NULL,
  status ENUM('Kosong','Terisi') NOT NULL DEFAULT 'Kosong'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS penyewa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  id_kamar INT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  no_hp VARCHAR(30) NOT NULL,
  email VARCHAR(100) NULL,
  alamat_asal TEXT NOT NULL,
  tanggal_masuk DATE NOT NULL,
  tanggal_keluar DATE NULL,
  status ENUM('Aktif','Dihapus') NOT NULL DEFAULT 'Aktif',
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (id_kamar) REFERENCES kamar(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tagihan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_penyewa INT NOT NULL,
  id_kamar INT NOT NULL,
  tanggal_tagihan DATE NOT NULL,
  periode_mulai DATE NOT NULL,
  periode_selesai DATE NOT NULL,
  total_tagihan INT NOT NULL,
  total_bayar INT NOT NULL DEFAULT 0,
  sisa_tagihan INT NOT NULL,
  status ENUM('Belum Lunas','Lunas') NOT NULL DEFAULT 'Belum Lunas',
  UNIQUE KEY uq_tagihan (id_penyewa, periode_mulai),
  FOREIGN KEY (id_penyewa) REFERENCES penyewa(id),
  FOREIGN KEY (id_kamar) REFERENCES kamar(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_tagihan INT NOT NULL,
  id_pemilik INT NULL,
  tanggal_bayar DATE NOT NULL,
  jumlah_bayar INT NOT NULL,
  metode ENUM('Tunai','Transfer') NOT NULL,
  catatan VARCHAR(255) NULL,
  sisa_setelah_bayar INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_tagihan) REFERENCES tagihan(id),
  FOREIGN KEY (id_pemilik) REFERENCES pemilik(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS keluhan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_penyewa INT NOT NULL,
  judul VARCHAR(150) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  deskripsi TEXT NOT NULL,
  tanggal_keluhan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Terkirim','Dibaca','Dibalas') NOT NULL DEFAULT 'Terkirim',
  FOREIGN KEY (id_penyewa) REFERENCES penyewa(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS balasan_keluhan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_keluhan INT NOT NULL UNIQUE,
  id_pemilik INT NOT NULL,
  isi_balasan TEXT NOT NULL,
  tanggal_balas DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_keluhan) REFERENCES keluhan(id),
  FOREIGN KEY (id_pemilik) REFERENCES pemilik(id)
) ENGINE=InnoDB;
