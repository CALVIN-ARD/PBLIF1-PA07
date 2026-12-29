# PBLIF1-PA07
# Aplikasi Pengelolaan Iuran Kas Kelas (PRO-07)

Aplikasi web: front-end (HTML, CSS, JavaScript) + back-end PHP + MySQL.

## Cara menjalankan (Laragon atau XAMPP)

1. Salin folder `PBLIF1-PA07` ke `www` (Laragon) atau `htdocs` (XAMPP).
2. Aktifkan **Apache** dan **MySQL**.
3. Buka phpMyAdmin, lalu **Import** file `database.sql` (membuat basis data `kas_kelas`, 5 tabel, dan data uji). Impor ulang akan menghapus data lama.
4. Jika user/password MySQL berbeda, ubah `koneksi.php`.
5. Buka `http://localhost/PBLIF1-PA07/`.

Jangan membuka berkas dengan klik dua kali (`file://`), karena PHP harus dijalankan lewat server.

## Akun uji

| Peran | Username | Password | Hak akses |
|---|---|---|---|
| Bendahara | `bendahara` | `bendahara123` | Lihat, tambah, ubah, hapus, dan laporan |
| Anggota | `anggota` | `anggota123` | Hanya lihat, cari, dan laporan |

## Berkas

| Berkas | Fungsi |
|---|---|
| `index.php` | Halaman awal |
| `login.php`, `logout.php` | Masuk dan keluar |
| `dashboard.php` | Saldo, pemasukan, pengeluaran, dan tunggakan |
| `koneksi.php` | Koneksi basis data |
| `style.css`, `app.js`, `logo.svg` | Tampilan, interaksi, dan logo |
| `database.sql` | Skema 5 tabel + data uji |

## Halaman per modul

| Modul | Halaman | Proses | Fungsi |
|---|---|---|---|
| Anggota | `anggota.php` | `tambah_anggota.php`, `ubah_anggota.php`, `hapus_anggota.php` | CRUD dan pencarian anggota |
| Jenis iuran | `iuran.php` | `tambah_iuran.php`, `ubah_iuran.php`, `hapus_iuran.php` | CRUD dan pencarian jenis iuran |
| Pembayaran | `pembayaran.php` | `tambah_pembayaran.php`, `ubah_pembayaran.php`, `hapus_pembayaran.php` | CRUD pembayaran, pencarian, filter tanggal |
| Pengeluaran | `pengeluaran.php` | `tambah_pengeluaran.php`, `ubah_pengeluaran.php`, `hapus_pengeluaran.php` | CRUD pengeluaran, pencarian, filter tanggal |
| Laporan | `laporan.php` | - | Rekap anggota, buku kas, ringkasan saldo |

Anggota dan jenis iuran yang sudah dipakai pada pembayaran tidak dapat dihapus.

## Basis data

| Tabel | Isi |
|---|---|
| `anggota` | NIM, nama, kelas |
| `jenis_iuran` | Nama iuran, nominal, periode |
| `pembayaran` | Pembayaran iuran (terhubung ke `anggota` dan `jenis_iuran`) |
| `pengeluaran` | Pengeluaran kas |
| `pengguna` | Akun login dan peran |

## Tim

| Nama | NIM | Modul |
|---|---|---|
| Calvin Ardyanto | 3312601014 | Pembayaran, pengeluaran, rekap, dashboard |
| Putri Natasha Sibarani | 3312601013 | Anggota, jenis iuran, rekap pembayaran |

**Manajer Proyek:** Swono Sibagariang, S.Kom., M.Kom.
Program Studi Teknik Informatika, Politeknik Negeri Batam
