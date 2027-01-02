<?php
session_start();
// Belum login? Lempar ke halaman awal
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
// Halaman ini hanya untuk bendahara
if (($_SESSION['role'] ?? '') !== 'bendahara') {
    header("Location: dashboard.php");
    exit();
}
include 'koneksi.php';

$is_bendahara = (($_SESSION['role'] ?? '') === 'bendahara');

// Pencarian dan filter tanggal (GET)
$cari   = mysqli_real_escape_string($koneksi, $_GET['cari'] ?? '');
$dari   = mysqli_real_escape_string($koneksi, $_GET['dari'] ?? '');
$sampai = mysqli_real_escape_string($koneksi, $_GET['sampai'] ?? '');

// Kalau ada ?id=... berarti sedang mengubah data: isi form dengan data lama (khusus bendahara)
$id   = (int) ($_GET['id'] ?? 0);
$edit = array('id_keluar' => 0, 'tanggal' => '', 'nominal' => '', 'keperluan' => '', 'keterangan' => '');
if ($is_bendahara && $id > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM pengeluaran WHERE id_keluar = $id");
    if (mysqli_num_rows($q) == 0) {
        header("Location: pengeluaran.php");
        exit();
    }
    $edit = mysqli_fetch_assoc($q);
    $edit['nominal'] = (int) $edit['nominal'];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengeluaran - Iuran Kas Kelas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Bar atas: nama aplikasi, pencarian, profil -->
  <div class="atas">
    <a class="merk" href="dashboard.php"><img src="logo.svg" alt="Logo"> Iuran Kas Kelas</a>

    <form class="cari" method="get" action="">
      <input type="search" name="cari" placeholder="Pencarian" value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>">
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

      <a href="dashboard.php">Dashboard</a>

      <a href="anggota.php">Data Master</a>

      <a href="pembayaran.php" class="aktif">Transaksi</a>
      <a href="pembayaran.php" class="sub">Pembayaran</a>
      <a href="pengeluaran.php" class="sub aktif">Pengeluaran</a>

      <a href="laporan.php">Laporan</a>
    </div>

    <!-- Isi halaman -->
    <div class="konten">

      <h1>Pengeluaran</h1>

<?php if ($is_bendahara) { ?>
      <!-- Form catat pengeluaran -->
      <form class="form-panel" action="<?php echo $id > 0 ? 'ubah_pengeluaran.php' : 'tambah_pengeluaran.php'; ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $edit['id_keluar']; ?>">
        <div class="kolom">
          <div class="k3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?php echo $edit['tanggal']; ?>" required>
          </div>
          <div class="k3">
            <label>Nominal</label>
            <input type="number" name="nominal" placeholder="Rp ..." min="1" value="<?php echo $edit['nominal']; ?>" required>
          </div>
          <div class="k6">
            <label>Keperluan</label>
            <input type="text" name="keperluan" placeholder="Keperluan" maxlength="150" value="<?php echo htmlspecialchars($edit['keperluan']); ?>" required>
          </div>
          <div class="k12">
            <label>Keterangan</label>
            <input type="text" name="keterangan" placeholder="Keterangan" maxlength="150" value="<?php echo htmlspecialchars($edit['keterangan']); ?>">
          </div>
        </div>
        <button type="submit" class="tombol">Simpan</button>
        <a href="pengeluaran.php" class="tombol tombol-abu">Batal</a>
        <br><br>
      </form>
<?php } ?>

      <!-- Riwayat pengeluaran -->
      <div class="baris-judul">
        <h2>Riwayat Pengeluaran</h2>
        <details class="dropdown">
          <summary class="tombol tombol-abu">Filter</summary>
          <div class="dropdown-isi dropdown-kanan filter-isi">
            <form method="get" action="pengeluaran.php">
              <input type="hidden" name="cari" value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>">
              <label>Dari tanggal</label>
              <input type="date" name="dari" value="<?php echo htmlspecialchars($_GET['dari'] ?? ''); ?>">
              <label>Sampai tanggal</label>
              <input type="date" name="sampai" value="<?php echo htmlspecialchars($_GET['sampai'] ?? ''); ?>">
              <button type="submit" class="tombol">Terapkan</button>
              <a href="pengeluaran.php" class="tombol tombol-abu">Reset</a>
            </form>
          </div>
        </details>
      </div>

      <div class="tabel-bungkus" style="margin-top:0">
        <table>
          <thead>
            <tr><th>No</th><th>Tanggal</th><th>Keperluan</th><th class="kanan">Nominal</th><th>Keterangan</th><?php if ($is_bendahara) { ?><th>Aksi</th><?php } ?></tr>
          </thead>
          <tbody>
          <?php
          $sql = "SELECT * FROM pengeluaran WHERE 1=1";
          if ($dari != "") {
              $sql .= " AND tanggal >= '$dari'";
          }
          if ($sampai != "") {
              $sql .= " AND tanggal <= '$sampai'";
          }
          if ($cari != "") {
              $sql .= " AND (keperluan LIKE '%$cari%' OR keterangan LIKE '%$cari%' OR nominal LIKE '%$cari%' OR tanggal LIKE '%$cari%' OR DATE_FORMAT(tanggal, '%d/%m/%Y') LIKE '%$cari%')";
          }
          $sql .= " ORDER BY tanggal DESC, id_keluar DESC";
          $query = mysqli_query($koneksi, $sql);
          $no = 1;
          while ($data = mysqli_fetch_assoc($query)) {
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo date('d/m/Y', strtotime($data['tanggal'])); ?></td>
              <td><?php echo htmlspecialchars($data['keperluan']); ?></td>
              <td class="kanan">Rp <?php echo number_format($data['nominal'], 0, ',', '.'); ?></td>
              <td><?php echo htmlspecialchars($data['keterangan']); ?></td>
              <?php if ($is_bendahara) { ?>
              <td>
                <a href="pengeluaran.php?id=<?php echo $data['id_keluar']; ?>">Edit</a> |
                <a href="hapus_pengeluaran.php?id=<?php echo $data['id_keluar']; ?>" class="hapus">Hapus</a>
              </td>
              <?php } ?>
            </tr>
          <?php
          }
          if ($no == 1) {
          ?>
            <tr><td colspan="<?php echo $is_bendahara ? 6 : 5; ?>" class="tengah">Data tidak ditemukan</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>

    </div> <!-- penutup .konten -->
  </div> <!-- penutup .halaman -->

  <script src="app.js"></script>
</body>
</html>
