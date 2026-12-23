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
$cek = mysqli_query($koneksi, "SELECT * FROM anggota WHERE nim = '$nim'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('NIM sudah terdaftar');
        history.back();
    </script>";
    exit();
}

$input = mysqli_query($koneksi, "INSERT INTO anggota (nim, nama, kelas) VALUES('$nim', '$nama', '$kelas')");

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href = 'anggota.php';
    </script>";
}
?>
