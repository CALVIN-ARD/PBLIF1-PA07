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
        window.location.href = 'iuran.php';
    </script>";
    exit();
}
include 'koneksi.php';

$id         = (int) ($_POST['id'] ?? 0);
$nama_iuran = mysqli_real_escape_string($koneksi, trim($_POST['nama_iuran'] ?? ''));
$nominal    = (float) ($_POST['nominal'] ?? 0);
$periode    = mysqli_real_escape_string($koneksi, trim($_POST['periode'] ?? ''));

// Validasi 1: tidak boleh kosong, nominal harus lebih dari 0
if ($nama_iuran == "" || $periode == "" || $nominal <= 0 || $nominal > 99999999) {
    echo "<script>
        alert('Nama iuran, nominal (lebih dari 0), dan periode wajib diisi');
        history.back();
    </script>";
    exit();
}

// Validasi 2: periode harus berformat tahun-bulan, contoh 2026-10
if (!preg_match("/^[0-9]{4}-[0-9]{2}$/", $periode)) {
    echo "<script>
        alert('Periode harus berformat tahun-bulan, contoh 2026-10');
        history.back();
    </script>";
    exit();
}

$result = mysqli_query($koneksi, "UPDATE jenis_iuran SET nama_iuran='$nama_iuran', nominal=$nominal, periode='$periode' WHERE id_iuran=$id");

if ($result) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href = 'iuran.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data');
        window.location.href = 'iuran.php';
    </script>";
}
?>
