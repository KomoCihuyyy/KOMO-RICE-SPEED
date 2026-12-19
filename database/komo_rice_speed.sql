

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  berat_kg INT NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  stok INT NOT NULL DEFAULT 0 COMMENT 'Jumlah kemasan',
  deskripsi TEXT,
  gambar VARCHAR(255),
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_pesanan VARCHAR(30) NOT NULL UNIQUE,
  pelanggan_id INT NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(12,2) NOT NULL,
  metode_pengiriman ENUM('ambil','antar') NOT NULL,
  alamat_pengiriman TEXT,
  status_pesanan ENUM('Menunggu','Diproses','Dikirim','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  catatan TEXT,
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id)
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  produk_id INT NOT NULL,
  nama_produk VARCHAR(100) NOT NULL,
  berat_kg INT NOT NULL,
  jumlah INT NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  FOREIGN KEY (produk_id) REFERENCES produk(id)
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL UNIQUE,
  metode ENUM('Tunai','Transfer') NOT NULL DEFAULT 'Tunai',
  status ENUM('Belum Dibayar','Menunggu Konfirmasi','Lunas') NOT NULL DEFAULT 'Belum Dibayar',
  tanggal_bayar DATETIME NULL,
  bukti VARCHAR(255),
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Akun admin awal: username admin, password admin123
INSERT INTO users (username, password, role)
VALUES ('admin', '$2y$12$CV1AcYSLxfnVnEn.oCXWDujFdBHmkUDR18yvayqt.0DJk3XFO0CeS', 'admin');

INSERT INTO produk (nama_produk, berat_kg, harga, stok, deskripsi) VALUES
('Beras Premium', 5, 78000, 30, 'Beras pilihan kualitas premium.'),
('Beras Premium', 10, 152000, 25, 'Kemasan 10 kg untuk kebutuhan keluarga.'),
('Beras Medium', 5, 68000, 40, 'Beras medium untuk konsumsi sehari-hari.'),
('Beras Medium', 25, 330000, 15, 'Kemasan ekonomis untuk kebutuhan lebih banyak.'),
('Beras Pandan Wangi', 5, 85000, 20, 'Beras aromatik dengan tekstur pulen.');
