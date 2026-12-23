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
        window.location.href = 'anggota.php';
    </script>";
    exit();
}
include 'koneksi.php';

$id    = (int) ($_POST['id'] ?? 0);
$nim   = mysqli_real_escape_string($koneksi, trim($_POST['nim'] ?? ''));
$nama  = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
$kelas = mysqli_real_escape_string($koneksi, trim($_POST['kelas'] ?? ''));

// Validasi 1: tidak boleh kosong
if ($nim == "" || $nama == "" || $kelas == "") {
    echo "<script>
        alert('NIM, nama, dan kelas wajib diisi');
        history.back();
    </script>";
    exit();
}

// Validasi 2: NIM tidak boleh sama dengan anggota lain
$cek = mysqli_query($koneksi, "SELECT * FROM anggota WHERE nim = '$nim' AND id_anggota <> $id");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('NIM sudah terdaftar');
        history.back();
    </script>";
    exit();
}

$result = mysqli_query($koneksi, "UPDATE anggota SET nim='$nim', nama='$nama', kelas='$kelas' WHERE id_anggota=$id");

if ($result) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data');
        window.location.href = 'anggota.php';
    </script>";
}
?>
