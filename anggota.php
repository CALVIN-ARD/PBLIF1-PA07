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
$cari  = mysqli_real_escape_string($koneksi, $_GET['cari'] ?? '');
$kelas = mysqli_real_escape_string($koneksi, $_GET['kelas'] ?? '');

// Mode form: ?tambah=1 (tambah data) atau ?id=... (ubah data), khusus bendahara
$form = $is_bendahara && (isset($_GET['tambah']) || isset($_GET['id']));
$id   = (int) ($_GET['id'] ?? 0);
$edit = array('id_anggota' => 0, 'nim' => '', 'nama' => '', 'kelas' => '');
if ($is_bendahara && $id > 0) {
    $q = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = $id");
    if (mysqli_num_rows($q) == 0) {
        header("Location: anggota.php");
        exit();
    }
    $edit = mysqli_fetch_assoc($q);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Anggota - Iuran Kas Kelas</title>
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
      <a href="anggota.php" class="sub aktif">Anggota</a>
      <a href="iuran.php" class="sub">Iuran</a>

      <a href="pembayaran.php">Transaksi</a>

      <a href="laporan.php">Laporan</a>
    </div>

    <!-- Isi halaman -->
    <div class="konten">

      <h1>Anggota</h1>

<?php if ($form) { ?>
      <!-- Form tambah / ubah anggota -->
      <form class="form-kotak" action="<?php echo $id > 0 ? 'ubah_anggota.php' : 'tambah_anggota.php'; ?>" method="post">
        <h2>Tambah / Ubah Anggota</h2>
        <input type="hidden" name="id" value="<?php echo $edit['id_anggota']; ?>">

        <label>NIM</label>
        <input type="text" name="nim" placeholder="NIM" maxlength="20" value="<?php echo htmlspecialchars($edit['nim']); ?>" required>

        <label>Nama</label>
        <input type="text" name="nama" placeholder="Nama anggota" maxlength="100" value="<?php echo htmlspecialchars($edit['nama']); ?>" required>

        <label>Kelas</label>
        <input type="text" name="kelas" placeholder="Kelas" maxlength="20" value="<?php echo htmlspecialchars($edit['kelas']); ?>" required>

        <button type="submit" class="tombol">Simpan</button>
        <a href="anggota.php" class="tombol tombol-abu">Batal</a>
      </form>

<?php } else { ?>
<?php if ($is_bendahara) { ?>
      <a href="anggota.php?tambah=1" class="tombol">+ Tambah Data</a>
<?php } ?>

      <details class="dropdown">
        <summary class="tombol tombol-abu">Filter</summary>
        <div class="dropdown-isi filter-isi">
          <form method="get" action="anggota.php">
            <input type="hidden" name="cari" value="<?php echo htmlspecialchars($_GET['cari'] ?? ''); ?>">
            <label>Kelas</label>
            <select name="kelas">
              <option value="">Semua kelas</option>
              <?php
              $pilih = mysqli_query($koneksi, "SELECT DISTINCT kelas FROM anggota ORDER BY kelas");
              while ($p = mysqli_fetch_assoc($pilih)) {
              ?>
                <option <?php if ($p['kelas'] == ($_GET['kelas'] ?? '')) echo 'selected'; ?>><?php echo htmlspecialchars($p['kelas']); ?></option>
              <?php } ?>
            </select>
            <button type="submit" class="tombol">Terapkan</button>
            <a href="anggota.php" class="tombol tombol-abu">Reset</a>
          </form>
        </div>
      </details>

      <div class="tabel-bungkus">
        <table>
          <thead>
            <tr><th>No</th><th>NIM</th><th>Nama</th><th>Kelas</th><?php if ($is_bendahara) { ?><th>Aksi</th><?php } ?></tr>
          </thead>
          <tbody>
          <?php
          // "WHERE 1=1" supaya kondisi berikutnya tinggal ditambah dengan AND
          $sql = "SELECT * FROM anggota WHERE 1=1";
          if ($cari != "") {
              $sql .= " AND (nim LIKE '%$cari%' OR nama LIKE '%$cari%' OR kelas LIKE '%$cari%')";
          }
          if ($kelas != "") {
              $sql .= " AND kelas = '$kelas'";
          }
          $sql .= " ORDER BY nim";
          $query = mysqli_query($koneksi, $sql);
          $no = 1;
          while ($data = mysqli_fetch_assoc($query)) {
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($data['nim']); ?></td>
              <td><?php echo htmlspecialchars($data['nama']); ?></td>
              <td><?php echo htmlspecialchars($data['kelas']); ?></td>
              <?php if ($is_bendahara) { ?>
              <td>
                <a href="anggota.php?id=<?php echo $data['id_anggota']; ?>">Edit</a> |
                <a href="hapus_anggota.php?id=<?php echo $data['id_anggota']; ?>" class="hapus">Hapus</a>
              </td>
              <?php } ?>
            </tr>
          <?php
          }
          // Kalau $no masih 1 berarti tidak ada baris data yang tampil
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
