<?php
session_start();
// Belum login? Lempar ke halaman awal
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
// Hanya bendahara yang boleh mengubah data
if (($_SESSION['role'] ?? '') !== 'bendahara') {
    echo "<script>
        alert('Akses ditolak: hanya bendahara yang dapat mengubah data');
        window.location.href = 'pembayaran.php';
    </script>";
    exit();
}
include 'koneksi.php';

$id_anggota = (int) ($_POST['id_anggota'] ?? 0);
$id_iuran   = (int) ($_POST['id_iuran'] ?? 0);
$tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
$nominal    = (float) ($_POST['nominal'] ?? 0);
$keterangan = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

// Validasi: anggota, iuran, tanggal wajib diisi dan nominal harus lebih dari 0
if ($id_anggota == 0 || $id_iuran == 0 || !strtotime($tanggal) || $nominal <= 0 || $nominal > 99999999) {
    echo "<script>
        alert('Anggota, iuran, tanggal, dan nominal (lebih dari 0) wajib diisi');
        history.back();
    </script>";
    exit();
}

$input = mysqli_query($koneksi, "INSERT INTO pembayaran (id_anggota, id_iuran, tanggal, nominal, keterangan) VALUES($id_anggota, $id_iuran, '$tanggal', $nominal, '$keterangan')");

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'pembayaran.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href = 'pembayaran.php';
    </script>";
}
?>
