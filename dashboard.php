<?php
session_start();
// Belum login? Lempar ke halaman awal
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include 'koneksi.php';

// Total pemasukan = jumlah semua pembayaran
$query     = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM pembayaran");
$pemasukan = (float) mysqli_fetch_assoc($query)['total'];

// Total pengeluaran = jumlah semua pengeluaran
$query       = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM pengeluaran");
$pengeluaran = (float) mysqli_fetch_assoc($query)['total'];

// Saldo kas = pemasukan - pengeluaran
$saldo = $pemasukan - $pengeluaran;

// Tunggakan: untuk setiap anggota dan setiap iuran, hitung kekurangan bayarnya
$tunggakan = 0;
$anggota = mysqli_query($koneksi, "SELECT id_anggota FROM anggota");
while ($a = mysqli_fetch_assoc($anggota)) {
    $iuran = mysqli_query($koneksi, "SELECT id_iuran, nominal FROM jenis_iuran");
    while ($i = mysqli_fetch_assoc($iuran)) {
        $cek = mysqli_query($koneksi, "SELECT SUM(nominal) AS dibayar FROM pembayaran WHERE id_anggota = " . $a['id_anggota'] . " AND id_iuran = " . $i['id_iuran']);
        $dibayar = (float) mysqli_fetch_assoc($cek)['dibayar'];
        if ($dibayar < $i['nominal']) {
            $tunggakan = $tunggakan + ($i['nominal'] - $dibayar);
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Iuran Kas Kelas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Bar atas: nama aplikasi, pencarian, profil -->
  <div class="atas">
    <a class="merk" href="dashboard.php"><img src="logo.svg" alt="Logo"> Iuran Kas Kelas</a>

    <form class="cari" method="get" action="<?php echo (($_SESSION['role'] ?? '') === 'bendahara') ? 'pembayaran.php' : 'laporan.php'; ?>">
      <?php if (($_SESSION['role'] ?? '') !== 'bendahara') { ?><input type="hidden" name="tampil" value="1"><input type="hidden" name="jenis" value="rekap"><?php } ?>
      <input type="search" name="cari" placeholder="Pencarian">
    </form>

    <details class="dropdown">
      <summary class="tombol-profil">Profil</summary>
      <div class="dropdown-isi dropdown-kanan">
        <p><?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo htmlspecialchars($_SESSION['role'] ?? 'anggota'); ?>)</p>
        <a href="logout.php">Keluar</a>
      </div>
    </details>
  </div>

  <div class="halaman">

    <!-- Menu samping -->
    <div class="menu">
      <p class="menu-judul">Menu</p>

      <a href="dashboard.php" class="aktif">Dashboard</a>

      <?php if (($_SESSION['role'] ?? '') === 'bendahara') { ?>
      <a href="anggota.php">Data Master</a>

      <a href="pembayaran.php">Transaksi</a>
      <?php } ?>

      <a href="laporan.php">Laporan</a>
    </div>

    <!-- Isi halaman -->
    <div class="konten">

      <h1>Dashboard</h1>

      <!-- Kartu dashboard -->
      <div class="kartu-wadah">
        <div class="kartu kartu-utama"><b>Saldo Kas</b><span>Rp <?php echo number_format($saldo, 0, ',', '.'); ?></span></div>
        <div class="kartu"><b>Pemasukan</b><span>Rp <?php echo number_format($pemasukan, 0, ',', '.'); ?></span></div>
        <div class="kartu"><b>Pengeluaran</b><span>Rp <?php echo number_format($pengeluaran, 0, ',', '.'); ?></span></div>
        <div class="kartu kartu-tunggakan"><b>Tunggakan</b><span>Rp <?php echo number_format($tunggakan, 0, ',', '.'); ?></span></div>
      </div>

    </div> <!-- penutup .konten -->
  </div> <!-- penutup .halaman -->

  <script src="app.js"></script>
</body>
</html>
