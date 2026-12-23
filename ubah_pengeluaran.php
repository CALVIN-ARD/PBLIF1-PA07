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
        window.location.href = 'pengeluaran.php';
    </script>";
    exit();
}
include 'koneksi.php';

$id         = (int) ($_POST['id'] ?? 0);
$tanggal    = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
$nominal    = (float) ($_POST['nominal'] ?? 0);
$keperluan  = mysqli_real_escape_string($koneksi, trim($_POST['keperluan'] ?? ''));
$keterangan = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

// Validasi: tanggal dan keperluan wajib diisi, nominal harus lebih dari 0
if (!strtotime($tanggal) || $keperluan == "" || $nominal <= 0 || $nominal > 99999999) {
    echo "<script>
        alert('Tanggal, nominal (lebih dari 0), dan keperluan wajib diisi');
        history.back();
    </script>";
    exit();
}

$result = mysqli_query($koneksi, "UPDATE pengeluaran SET tanggal='$tanggal', keperluan='$keperluan', nominal=$nominal, keterangan='$keterangan' WHERE id_keluar=$id");

if ($result) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href = 'pengeluaran.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data');
        window.location.href = 'pengeluaran.php';
    </script>";
}
?>
