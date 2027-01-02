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

// Pencarian dan filter (GET)
$cari    = mysqli_real_escape_string($koneksi, $_GET['cari'] ?? '');
$periode = mysqli_real_escape_string($koneksi, $_GET['periode'] ?? '');

// Mode form: ?tambah=1 (tambah data) atau ?id=... (ubah data), khusus bendahara
$form = $is_bendahara && (isset($_GET['tambah']) || isset($_GET['id']));
$id   = (int) ($_GET['id'] ?? 0);
$edit = array('id_iuran' => 0, 'nama_iuran' => '', 'nominal' => '', 'periode' => '');
if ($is_bendahara && $id > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM jenis_iuran WHERE id_iuran = $id");
    if (mysqli_num_rows($q) == 0) {
        header("Location: iuran.php");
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
  <title>Iuran - Iuran Kas Kelas</title>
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

      <a href="anggota.php" class="aktif">Data Master</a>
      <a href="anggota.php" class="sub">Anggota</a>
      <a href="iuran.php" class="sub aktif">Iuran</a>

      <a href="pembayaran.php">Transaksi</a>

      <a href="laporan.php">Laporan</a>
    </div>

    <!-- Isi halaman -->
    <div class="konten">

      <h1>Iuran</h1>

<?php if ($form) { ?>
      <!-- Form tambah / ubah iuran -->
      <form class="form-kotak" action="<?php echo $id > 0 ? 'ubah_iuran.php' : 'tambah_iuran.php'; ?>" method="post">
        <h2>Tambah / Ubah Iuran</h2>
        <input type="hidden" name="id" value="<?php echo $edit['id_iuran']; ?>">

        <label>Nama iuran</label>
        <input type="text" name="nama_iuran" placeholder="Nama iuran" maxlength="100" value="<?php echo htmlspecialchars($edit['nama_iuran']); ?>" required>

        <label>Nominal</label>
        <input type="number" name="nominal" placeholder="Rp ..." min="1" value="<?php echo $edit['nominal']; ?>" required>

        <label>Periode</label>
        <input type="month" name="periode" placeholder="Periode, contoh: 2026-10" value="<?php echo htmlspecialchars($edit['periode']); ?>" required>

        <button type="submit" class="tombol">Simpan</button>
        <a href="iuran.php" class="tombol tombol-abu">Batal</a>
      </form>

<?php } else { ?>
<?php if ($is_bendahara) { ?>
      <a href="iuran.php?tambah=1" class="tombol">+ Tambah Data</a>
<?php } ?>

      <details class="dropdown">
        <summary class="tombol tombol-abu">Filter</summary>
        <div class="dropdown-isi filter-isi">
          <form method="get" action="iuran.php">
            <input type="hidden" name="cari" value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>">
            <label>Periode</label>
            <select name="periode">
              <option value="">Semua periode</option>
              <?php
              $pilih = mysqli_query($koneksi, "SELECT DISTINCT periode FROM jenis_iuran ORDER BY periode");
              while ($p = mysqli_fetch_assoc($pilih)) {
              ?>
                <option <?php if ($p['periode'] == ($_GET['periode'] ?? '')) echo 'selected'; ?>><?php echo htmlspecialchars($p['periode']); ?></option>
              <?php } ?>
            </select>
            <button type="submit" class="tombol">Terapkan</button>
            <a href="iuran.php" class="tombol tombol-abu">Reset</a>
          </form>
        </div>
      </details>

      <div class="tabel-bungkus">
        <table>
          <thead>
            <tr><th>No</th><th>Nama iuran</th><th class="kanan">Nominal</th><th>Periode</th><?php if ($is_bendahara) { ?><th>Aksi</th><?php } ?></tr>
          </thead>
          <tbody>
          <?php
          $sql = "SELECT * FROM jenis_iuran WHERE 1=1";
          if ($cari != "") {
              $sql .= " AND (nama_iuran LIKE '%$cari%' OR nominal LIKE '%$cari%' OR periode LIKE '%$cari%')";
          }
          if ($periode != "") {
              $sql .= " AND periode = '$periode'";
          }
          $sql .= " ORDER BY periode, id_iuran";
          $query = mysqli_query($koneksi, $sql);
          $no = 1;
          while ($data = mysqli_fetch_assoc($query)) {
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($data['nama_iuran']); ?></td>
              <td class="kanan">Rp <?php echo number_format($data['nominal'], 0, ',', '.'); ?></td>
              <td><?php echo htmlspecialchars($data['periode']); ?></td>
              <?php if ($is_bendahara) { ?>
              <td>
                <a href="iuran.php?id=<?php echo $data['id_iuran']; ?>">Edit</a> |
                <a href="hapus_iuran.php?id=<?php echo $data['id_iuran']; ?>" class="hapus">Hapus</a>
              </td>
              <?php } ?>
            </tr>
          <?php
          }
          if ($no == 1) {
          ?>
            <tr><td colspan="<?php echo $is_bendahara ? 5 : 4; ?>" class="tengah">Data tidak ditemukan</td></tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
<?php } ?>

    </div> <!-- penutup .konten -->
  </div> <!-- penutup .halaman -->

  <script src="app.js"></script>
</body>
</html>
