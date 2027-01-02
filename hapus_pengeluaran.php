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
$id = (int) ($_GET['id'] ?? 0);
$result = mysqli_query($koneksi, "DELETE FROM pengeluaran WHERE id_keluar=$id");
// Berhasil hanya kalau ada baris yang benar-benar terhapus
$pesan = ($result && mysqli_affected_rows($koneksi) > 0) ? 'Data berhasil dihapus' : 'Gagal menghapus data';
echo "<script>
    alert('$pesan');
    window.location.href = 'pengeluaran.php';
</script>";
?>
