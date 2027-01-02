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
$edit = array('id_bayar' => 0, 'id_anggota' => 0, 'id_iuran' => 0, 'tanggal' => '', 'nominal' => '', 'keterangan' => '');
if ($is_bendahara && $id > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_bayar = $id");
    if (mysqli_num_rows($q) == 0) {
        header("Location: pembayaran.php");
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
  <title>Pembayaran - Iuran Kas Kelas</title>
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
      <a href="pembayaran.php" class="sub aktif">Pembayaran</a>
      <a href="pengeluaran.php" class="sub">Pengeluaran</a>

      <a href="laporan.php">Laporan</a>
    </div>

    <!-- Isi halaman -->
    <div class="konten">

      <h1>Pembayaran</h1>

<?php if ($is_bendahara) { ?>
      <!-- Form catat pembayaran -->
      <form class="form-panel" action="<?php echo $id > 0 ? 'ubah_pembayaran.php' : 'tambah_pembayaran.php'; ?>" method="post">
        <input type="hidden" name="id" value="<?php echo $edit['id_bayar']; ?>">
        <div class="kolom">
          <div class="k6">
            <label>Anggota</label>
            <select name="id_anggota" required>
              <option value="">Pilih anggota</option>
              <?php
              $pilih = mysqli_query($koneksi, "SELECT id_anggota, nim, nama FROM anggota ORDER BY nim");
              while ($p = mysqli_fetch_assoc($pilih)) {
              ?>
                <option value="<?php echo $p['id_anggota']; ?>" <?php if ($p['id_anggota'] == $edit['id_anggota']) echo 'selected'; ?>><?php echo htmlspecialchars($p['nim'] . ' - ' . $p['nama']); ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="k6">
            <label>Iuran</label>
            <select name="id_iuran" required>
              <option value="">Pilih iuran</option>
              <?php
              $pilih = mysqli_query($koneksi, "SELECT id_iuran, nama_iuran, periode FROM jenis_iuran ORDER BY id_iuran");
              while ($p = mysqli_fetch_assoc($pilih)) {
              ?>
                <option value="<?php echo $p['id_iuran']; ?>" <?php if ($p['id_iuran'] == $edit['id_iuran']) echo 'selected'; ?>><?php echo htmlspecialchars($p['nama_iuran'] . ' (' . $p['periode'] . ')'); ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="k3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?php echo $edit['tanggal']; ?>" required>
          </div>
          <div class="k3">
            <label>Nominal</label>
            <input type="number" name="nominal" placeholder="Rp ..." min="1" value="<?php echo $edit['nominal']; ?>" required>
          </div>
          <div class="k6">
            <label>Keterangan</label>
            <input type="text" name="keterangan" placeholder="Keterangan" maxlength="150" value="<?php echo htmlspecialchars($edit['keterangan']); ?>">
          </div>
        </div>
        <button type="submit" class="tombol">Simpan</button>
        <a href="pembayaran.php" class="tombol tombol-abu">Batal</a>
        <br><br>
      </form>
<?php } ?>

      <!-- Riwayat pembayaran -->
      <div class="baris-judul">
        <h2>Riwayat Pembayaran</h2>
        <details class="dropdown">
          <summary class="tombol tombol-abu">Filter</summary>
          <div class="dropdown-isi dropdown-kanan filter-isi">
            <form method="get" action="pembayaran.php">
              <input type="hidden" name="cari" value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>">
              <label>Dari tanggal</label>
              <input type="date" name="dari" value="<?php echo htmlspecialchars($_GET['dari'] ?? ''); ?>">
              <label>Sampai tanggal</label>
              <input type="date" name="sampai" value="<?php echo htmlspecialchars($_GET['sampai'] ?? ''); ?>">
              <button type="submit" class="tombol">Terapkan</button>
              <a href="pembayaran.php" class="tombol tombol-abu">Reset</a>
            </form>
          </div>
        </details>
      </div>

      <div class="tabel-bungkus" style="margin-top:0">
        <table>
          <thead>
            <tr><th>No</th><th>Tanggal</th><th>Anggota</th><th>Iuran</th><th class="kanan">Nominal</th><?php if ($is_bendahara) { ?><th>Aksi</th><?php } ?></tr>
          </thead>
          <tbody>
          <?php
          // JOIN = menggabungkan tabel pembayaran dengan anggota dan jenis_iuran untuk mengambil namanya
          $sql = "SELECT p.*, a.nama, i.nama_iuran
                  FROM pembayaran p
                  JOIN anggota a ON p.id_anggota = a.id_anggota
                  JOIN jenis_iuran i ON p.id_iuran = i.id_iuran
                  WHERE 1=1";
          if ($dari != "") {
              $sql .= " AND p.tanggal >= '$dari'";
          }
          if ($sampai != "") {
              $sql .= " AND p.tanggal <= '$sampai'";
          }
          if ($cari != "") {
              $sql .= " AND (a.nama LIKE '%$cari%' OR a.nim LIKE '%$cari%' OR i.nama_iuran LIKE '%$cari%' OR p.keterangan LIKE '%$cari%' OR p.tanggal LIKE '%$cari%' OR DATE_FORMAT(p.tanggal, '%d/%m/%Y') LIKE '%$cari%')";
          }
          $sql .= " ORDER BY p.tanggal DESC, p.id_bayar DESC";
          $query = mysqli_query($koneksi, $sql);
          $no = 1;
          while ($data = mysqli_fetch_assoc($query)) {
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo date('d/m/Y', strtotime($data['tanggal'])); ?></td>
              <td><?php echo htmlspecialchars($data['nama']); ?></td>
              <td><?php echo htmlspecialchars($data['nama_iuran']); ?></td>
              <td class="kanan">Rp <?php echo number_format($data['nominal'], 0, ',', '.'); ?></td>
              <?php if ($is_bendahara) { ?>
              <td>
                <a href="pembayaran.php?id=<?php echo $data['id_bayar']; ?>">Edit</a> |
                <a href="hapus_pembayaran.php?id=<?php echo $data['id_bayar']; ?>" class="hapus">Hapus</a>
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
