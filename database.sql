-- =====================================================
-- PBLIF1-PA07 : Aplikasi Pengelolaan Iuran Kas Kelas
-- Cara pakai: buka phpMyAdmin (Laragon) > tab Import > pilih file ini
-- =====================================================

CREATE DATABASE IF NOT EXISTS kas_kelas
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE kas_kelas;

-- Hapus tabel lama dulu (tabel yang bergantung dihapus lebih dulu)
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS pengeluaran;
DROP TABLE IF EXISTS jenis_iuran;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS pengguna;

-- ---------- Pengguna (untuk login Bendahara & Anggota) ----------
CREATE TABLE pengguna (
  id_pengguna INT NOT NULL AUTO_INCREMENT,
  username    VARCHAR(50)  NOT NULL,
  password    VARCHAR(255) NOT NULL,
  role        ENUM('bendahara', 'anggota') NOT NULL DEFAULT 'anggota',
  PRIMARY KEY (id_pengguna),
  UNIQUE KEY uq_pengguna_username (username)
) ENGINE=InnoDB;

-- ---------- Anggota ----------
CREATE TABLE anggota (
  id_anggota INT NOT NULL AUTO_INCREMENT,
  nim        VARCHAR(20)  NOT NULL,
  nama       VARCHAR(100) NOT NULL,
  kelas      VARCHAR(20)  NOT NULL,
  PRIMARY KEY (id_anggota),
  UNIQUE KEY uq_anggota_nim (nim)
) ENGINE=InnoDB;

-- ---------- Jenis iuran (tagihan) ----------
-- periode ditulis tahun-bulan, contoh: 2026-10
CREATE TABLE jenis_iuran (
  id_iuran   INT NOT NULL AUTO_INCREMENT,
  nama_iuran VARCHAR(100) NOT NULL,
  nominal    DECIMAL(10,2) NOT NULL,
  periode    VARCHAR(30)  NOT NULL,
  PRIMARY KEY (id_iuran)
) ENGINE=InnoDB;

-- ---------- Pembayaran (pemasukan) ----------
-- Anggota / iuran yang sudah dipakai pembayaran tidak bisa dihapus
CREATE TABLE pembayaran (
  id_bayar   INT NOT NULL AUTO_INCREMENT,
  id_anggota INT NOT NULL,
  id_iuran   INT NOT NULL,
  tanggal    DATE NOT NULL,
  nominal    DECIMAL(10,2) NOT NULL,
  keterangan VARCHAR(150) NOT NULL DEFAULT '',
  PRIMARY KEY (id_bayar),
  CONSTRAINT fk_bayar_anggota FOREIGN KEY (id_anggota) REFERENCES anggota (id_anggota)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_bayar_iuran FOREIGN KEY (id_iuran) REFERENCES jenis_iuran (id_iuran)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------- Pengeluaran ----------
CREATE TABLE pengeluaran (
  id_keluar  INT NOT NULL AUTO_INCREMENT,
  tanggal    DATE NOT NULL,
  keperluan  VARCHAR(150) NOT NULL,
  nominal    DECIMAL(10,2) NOT NULL,
  keterangan VARCHAR(150) NOT NULL DEFAULT '',
  PRIMARY KEY (id_keluar)
) ENGINE=InnoDB;

-- =====================================================
-- DATA
-- =====================================================

-- Akun login:
--   bendahara / bendahara123 (kelola penuh)
--   anggota   / anggota123   (hanya lihat)
INSERT INTO pengguna (username, password, role) VALUES
  ('bendahara', MD5('bendahara123'), 'bendahara'),
  ('anggota',   MD5('anggota123'),   'anggota');

-- Anggota asli kelas IF 1A Pagi (29 orang)
INSERT INTO anggota (id_anggota, nim, nama, kelas) VALUES
  (1, '3312601002', 'Nofia Ayu Khumairoh', 'IF 1A Pagi'),
  (2, '3312601004', 'Mulan Shine Sianturi', 'IF 1A Pagi'),
  (3, '3312601005', 'Novita Evelyn L. Tobing', 'IF 1A Pagi'),
  (4, '3312601006', 'Zaskia Maharani', 'IF 1A Pagi'),
  (5, '3312601007', 'Jubran Dewantoro', 'IF 1A Pagi'),
  (6, '3312601008', 'Syakiil Radja Noverdiansyah', 'IF 1A Pagi'),
  (7, '3312601009', 'Habiburrahman Elshirazy', 'IF 1A Pagi'),
  (8, '3312601010', 'Nadine Aulia Putri', 'IF 1A Pagi'),
  (9, '3312601011', 'Abdullah Al Haddad', 'IF 1A Pagi'),
  (10, '3312601012', 'Afrisha viona Delfia', 'IF 1A Pagi'),
  (11, '3312601013', 'Putri Natasha Sibarani', 'IF 1A Pagi'),
  (12, '3312601014', 'Calvin Ardyanto', 'IF 1A Pagi'),
  (13, '3312601015', 'Shamsiah', 'IF 1A Pagi'),
  (14, '3312601016', 'Raisa Aulia Safitry', 'IF 1A Pagi'),
  (15, '3312601017', 'Fauqi Amaresa', 'IF 1A Pagi'),
  (16, '3312601018', 'Nesya Anggriani', 'IF 1A Pagi'),
  (17, '3312601019', 'Gelvin Raymond Pakpahan', 'IF 1A Pagi'),
  (18, '3312601020', 'Muhammad Hafidz', 'IF 1A Pagi'),
  (19, '3312601021', 'Aisy Nassiwa Ilhami', 'IF 1A Pagi'),
  (20, '3312601022', 'Kayla Putri Tilana', 'IF 1A Pagi'),
  (21, '3312601023', 'M. Aditya Ramadhan Putra', 'IF 1A Pagi'),
  (22, '3312601024', 'Azizah Sofy Azahra', 'IF 1A Pagi'),
  (23, '3312601025', 'Nazwa Adellia Fitri', 'IF 1A Pagi'),
  (24, '3312601026', 'Resvi Adinda Putri', 'IF 1A Pagi'),
  (25, '3312601027', 'Keyla Angrum Mulyasari', 'IF 1A Pagi'),
  (26, '3312601028', 'Muhamad Zaki Safii', 'IF 1A Pagi'),
  (27, '3312601029', 'Sharim Adhika', 'IF 1A Pagi'),
  (28, '3312601030', 'Thesalonika Br Sianturi', 'IF 1A Pagi'),
  (29, '3312601031', 'Abib Septian Parsa', 'IF 1A Pagi');

-- Data uji (boleh dihapus): iuran, pembayaran, pengeluaran
INSERT INTO jenis_iuran (id_iuran, nama_iuran, nominal, periode) VALUES
  (1, 'Kas Oktober',    20000, '2026-10'),
  (2, 'Kas November',   20000, '2026-11'),
  (3, 'Kegiatan Kelas', 50000, '2026-10');

INSERT INTO pembayaran (id_bayar, id_anggota, id_iuran, tanggal, nominal, keterangan) VALUES
  (1, 1, 1, '2026-10-05', 20000, 'Lunas'),
  (2, 2, 1, '2026-10-05', 20000, ''),
  (3, 3, 1, '2026-10-06', 20000, ''),
  (4, 4, 1, '2026-10-07', 10000, 'Dicicil'),
  (5, 5, 1, '2026-10-08', 20000, ''),
  (6, 1, 3, '2026-10-12', 50000, ''),
  (7, 2, 3, '2026-10-12', 50000, ''),
  (8, 1, 2, '2026-11-02', 20000, '');

INSERT INTO pengeluaran (id_keluar, tanggal, keperluan, nominal, keterangan) VALUES
  (1, '2026-10-12', 'Fotokopi materi',    35000, 'Materi praktikum'),
  (2, '2026-10-15', 'Spidol & penghapus', 45000, ''),
  (3, '2026-10-28', 'Konsumsi',           80000, 'Kerja kelompok');
