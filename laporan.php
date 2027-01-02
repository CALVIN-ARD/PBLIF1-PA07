<?php
session_start();
// Belum login? Lempar ke halaman awal
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include 'koneksi.php';

// Ambil pilihan dari form (GET)
$jenis      = $_GET['jenis'] ?? "";
$periode    = mysqli_real_escape_string($koneksi, $_GET['periode'] ?? "");
$id_anggota = (int) ($_GET['anggota'] ?? 0);
$status     = $_GET['status'] ?? "";
$cari       = mysqli_real_escape_string($koneksi, trim($_GET['cari'] ?? ""));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan - Iuran Kas Kelas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Bar atas: nama aplikasi, pencarian, profil -->
  <div class="atas">
    <a class="merk" href="dashboard.php"><img src="logo.svg" alt="Logo"> Iuran Kas Kelas</a>

    <form class="cari" method="get" action="laporan.php">
      <input type="hidden" name="tampil" value="1"><input type="hidden" name="jenis" value="rekap">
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

      <?php if (($_SESSION['role'] ?? '') === 'bendahara') { ?>
      <a href="anggota.php">Data Master</a>

      <a href="pembayaran.php">Transaksi</a>
      <?php } ?>

      <a href="laporan.php" class="aktif">Laporan</a>
    </div>

    <!-- Isi halaman -->
    <div class="konten">

      <h1>Laporan</h1>

      <!-- Form pilihan laporan -->
      <form class="form-panel" method="get" action="laporan.php">
        <input type="hidden" name="tampil" value="1">
        <div class="laporan-kolom">
          <div>
            <label>Jenis Laporan</label>
            <select name="jenis">
              <option value="">Pilih jenis laporan</option>
              <option value="rekap" <?php if ($jenis == "rekap") echo 'selected'; ?>>Rekap anggota sudah/belum membayar</option>
              <option value="bukukas" <?php if ($jenis == "bukukas") echo 'selected'; ?>>Buku kas pemasukan dan pengeluaran</option>
              <option value="saldo" <?php if ($jenis == "saldo") echo 'selected'; ?>>Ringkasan saldo per periode</option>
            </select>
          </div>
          <div>
            <label>Periode</label>
            <select name="periode">
              <option value="">Semua periode</option>
              <?php
              // Periode = bulan (tahun-bulan) dari iuran dan dari semua transaksi
              $pilih = mysqli_query($koneksi, "SELECT periode AS bulan FROM jenis_iuran
                  UNION SELECT DATE_FORMAT(tanggal, '%Y-%m') FROM pembayaran
                  UNION SELECT DATE_FORMAT(tanggal, '%Y-%m') FROM pengeluaran
                  ORDER BY bulan");
              while ($p = mysqli_fetch_assoc($pilih)) {
              ?>
                <option <?php if ($p['bulan'] == $periode) echo 'selected'; ?>><?php echo htmlspecialchars($p['bulan']); ?></option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label>Anggota (khusus rekap)</label>
            <select name="anggota">
              <option value="">Semua anggota</option>
              <?php
              $pilih = mysqli_query($koneksi, "SELECT id_anggota, nim, nama FROM anggota ORDER BY nim");
              while ($p = mysqli_fetch_assoc($pilih)) {
              ?>
                <option value="<?php echo $p['id_anggota']; ?>" <?php if ($p['id_anggota'] == $id_anggota) echo 'selected'; ?>><?php echo htmlspecialchars($p['nim'] . ' - ' . $p['nama']); ?></option>
              <?php } ?>
            </select>
          </div>
          <div>
            <label>Status bayar (khusus rekap)</label>
            <select name="status">
              <option value="">Semua status</option>
              <option value="sudah" <?php if ($status == "sudah") echo 'selected'; ?>>Sudah</option>
              <option value="belum" <?php if ($status == "belum") echo 'selected'; ?>>Belum</option>
            </select>
          </div>
        </div>
        <button type="submit" class="tombol">Tampilkan</button>
        <br><br>
      </form>

      <p class="petunjuk">Jenis laporan: rekap anggota sudah/belum membayar | buku kas pemasukan dan pengeluaran | ringkasan saldo per periode</p>
      <h2>Tabel Rekap</h2>

      <?php if (!isset($_GET['tampil'])) { ?>
        <!-- Belum klik Tampilkan: tampilkan petunjuk saja -->
        <p class="petunjuk">Pilih jenis laporan, lalu klik Tampilkan.</p>
      <?php } elseif ($jenis != "rekap" && $jenis != "bukukas" && $jenis != "saldo") { ?>
        <!-- Validasi: jenis laporan wajib dipilih -->
        <p class="pesan">Jenis laporan wajib dipilih</p>
      <?php } ?>

    <?php /* ================= LAPORAN 1: REKAP SUDAH / BELUM MEMBAYAR ================= */ ?>
    <?php if ($jenis == "rekap") { ?>
      <div class="tabel-bungkus">
        <table>
          <tr>
            <th>No</th>
            <th>Anggota</th>
            <th>Iuran</th>
            <th>Status</th>
            <th class="kanan">Nominal</th>
          </tr>
          <?php
          $no    = 1;
          $total = 0;

          // Ambil anggota (semua, atau satu anggota saja kalau dipilih)
          $sql_anggota = "SELECT * FROM anggota";
          if ($id_anggota > 0) {
              $sql_anggota .= " WHERE id_anggota = $id_anggota";
          }
          // Pencarian nama atau NIM anggota
          if ($cari != "") {
              $sql_anggota .= ($id_anggota > 0 ? " AND" : " WHERE") . " (nama LIKE '%$cari%' OR nim LIKE '%$cari%')";
          }
          $sql_anggota .= " ORDER BY nim";
          $anggota = mysqli_query($koneksi, $sql_anggota);

          // Untuk setiap anggota, cek setiap iuran: sudah dibayar penuh atau belum
          while ($a = mysqli_fetch_assoc($anggota)) {
              $sql_iuran = "SELECT * FROM jenis_iuran";
              if ($periode != "") {
                  $sql_iuran .= " WHERE periode = '$periode'";
              }
              $iuran = mysqli_query($koneksi, $sql_iuran);

              while ($i = mysqli_fetch_assoc($iuran)) {
                  $cek = mysqli_query($koneksi, "SELECT SUM(nominal) AS dibayar FROM pembayaran WHERE id_anggota = " . $a['id_anggota'] . " AND id_iuran = " . $i['id_iuran']);
                  $dibayar = (float) mysqli_fetch_assoc($cek)['dibayar'];
                  // Lewati baris yang statusnya tidak sesuai pilihan filter
                  $status_baris = ($dibayar >= $i['nominal']) ? "sudah" : "belum";
                  if (($status == "sudah" || $status == "belum") && $status != $status_baris) {
                      continue;
                  }
                  $total = $total + $dibayar;
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($a['nama']); ?></td>
              <td><?php echo htmlspecialchars($i['nama_iuran']); ?></td>
              <td>
                <?php if ($dibayar >= $i['nominal']) { ?>
                  <span class="sudah">Sudah</span>
                <?php } else { ?>
                  <span class="belum">Belum</span>
                <?php } ?>
              </td>
              <td class="kanan"><?php echo 'Rp ' . number_format($dibayar, 0, ',', '.'); ?></td>
            </tr>
          <?php
              }
          }
          if ($no == 1) {
          ?>
            <tr><td colspan="5" class="tengah">Data tidak ditemukan</td></tr>
          <?php } else { ?>
            <tr class="jumlah"><td colspan="4" class="kanan">Total/Jumlah</td><td class="kanan"><?php echo 'Rp ' . number_format($total, 0, ',', '.'); ?></td></tr>
          <?php } ?>
        </table>
      </div>
    <?php } ?>


    <?php /* ================= LAPORAN 2: BUKU KAS ================= */ ?>
    <?php
    if ($jenis == "bukukas") {
        // Kalau periode dipilih, hanya ambil transaksi pada bulan itu
        $filter_masuk  = "";
        $filter_keluar = "";
        if ($periode != "") {
            $filter_masuk  = " WHERE DATE_FORMAT(p.tanggal, '%Y-%m') = '$periode'";
            $filter_keluar = " WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$periode'";
        }
        $data_masuk = mysqli_query($koneksi, "SELECT p.tanggal, p.nominal, a.nama, i.nama_iuran
            FROM pembayaran p
            JOIN anggota a ON p.id_anggota = a.id_anggota
            JOIN jenis_iuran i ON p.id_iuran = i.id_iuran" . $filter_masuk . " ORDER BY p.tanggal");
        $data_keluar = mysqli_query($koneksi, "SELECT * FROM pengeluaran" . $filter_keluar . " ORDER BY tanggal");
    ?>
      <h2>Pemasukan</h2>
      <div class="tabel-bungkus" style="margin-top:0">
        <table>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Uraian</th>
            <th class="kanan">Nominal</th>
          </tr>
          <?php
          $no = 1;
          $total_masuk = 0;
          while ($data = mysqli_fetch_assoc($data_masuk)) {
              $total_masuk = $total_masuk + $data['nominal'];
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo date('d/m/Y', strtotime($data['tanggal'])); ?></td>
              <td><?php echo htmlspecialchars($data['nama'] . ' - ' . $data['nama_iuran']); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($data['nominal'], 0, ',', '.'); ?></td>
            </tr>
          <?php
          }
          if ($no == 1) {
          ?>
            <tr><td colspan="4" class="tengah">Data tidak ditemukan</td></tr>
          <?php } ?>
          <tr class="jumlah"><td colspan="3" class="kanan">Total Pemasukan</td><td class="kanan"><?php echo 'Rp ' . number_format($total_masuk, 0, ',', '.'); ?></td></tr>
        </table>
      </div>

      <h2 style="margin-top:24px">Pengeluaran</h2>
      <div class="tabel-bungkus" style="margin-top:0">
        <table>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Keperluan</th>
            <th class="kanan">Nominal</th>
          </tr>
          <?php
          $no = 1;
          $total_keluar = 0;
          while ($data = mysqli_fetch_assoc($data_keluar)) {
              $total_keluar = $total_keluar + $data['nominal'];
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo date('d/m/Y', strtotime($data['tanggal'])); ?></td>
              <td><?php echo htmlspecialchars($data['keperluan']); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($data['nominal'], 0, ',', '.'); ?></td>
            </tr>
          <?php
          }
          if ($no == 1) {
          ?>
            <tr><td colspan="4" class="tengah">Data tidak ditemukan</td></tr>
          <?php } ?>
          <tr class="jumlah"><td colspan="3" class="kanan">Total Pengeluaran</td><td class="kanan"><?php echo 'Rp ' . number_format($total_keluar, 0, ',', '.'); ?></td></tr>
        </table>
      </div>

      <div class="tabel-bungkus">
        <table>
          <tr class="jumlah"><td class="kanan">Saldo (Pemasukan - Pengeluaran)</td><td class="kanan" style="width:200px"><?php echo 'Rp ' . number_format($total_masuk - $total_keluar, 0, ',', '.'); ?></td></tr>
        </table>
      </div>
    <?php } ?>


    <?php /* ================= LAPORAN 3: RINGKASAN SALDO PER PERIODE ================= */ ?>
    <?php if ($jenis == "saldo") { ?>
      <div class="tabel-bungkus">
        <table>
          <tr>
            <th>No</th>
            <th>Periode</th>
            <th class="kanan">Pemasukan</th>
            <th class="kanan">Pengeluaran</th>
            <th class="kanan">Saldo</th>
          </tr>
          <?php
          $no           = 1;
          $total_masuk  = 0;
          $total_keluar = 0;

          // Ambil semua bulan yang punya transaksi
          $daftar_bulan = mysqli_query($koneksi, "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan FROM pembayaran
              UNION SELECT DATE_FORMAT(tanggal, '%Y-%m') FROM pengeluaran
              ORDER BY bulan");

          while ($b = mysqli_fetch_assoc($daftar_bulan)) {
              // Kalau periode dipilih, lewati bulan yang lain
              if ($periode != "" && $b['bulan'] != $periode) {
                  continue;
              }
              $q1 = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM pembayaran WHERE DATE_FORMAT(tanggal, '%Y-%m') = '" . $b['bulan'] . "'");
              $masuk = (float) mysqli_fetch_assoc($q1)['total'];

              $q2 = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM pengeluaran WHERE DATE_FORMAT(tanggal, '%Y-%m') = '" . $b['bulan'] . "'");
              $keluar = (float) mysqli_fetch_assoc($q2)['total'];

              $total_masuk  = $total_masuk + $masuk;
              $total_keluar = $total_keluar + $keluar;
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($b['bulan']); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($masuk, 0, ',', '.'); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($keluar, 0, ',', '.'); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($masuk - $keluar, 0, ',', '.'); ?></td>
            </tr>
          <?php
          }
          if ($no == 1) {
          ?>
            <tr><td colspan="5" class="tengah">Data tidak ditemukan</td></tr>
          <?php } else { ?>
            <tr class="jumlah">
              <td colspan="2" class="kanan">Total/Jumlah</td>
              <td class="kanan"><?php echo 'Rp ' . number_format($total_masuk, 0, ',', '.'); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($total_keluar, 0, ',', '.'); ?></td>
              <td class="kanan"><?php echo 'Rp ' . number_format($total_masuk - $total_keluar, 0, ',', '.'); ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    <?php } ?>

    </div> <!-- penutup .konten -->
  </div> <!-- penutup .halaman -->

  <script src="app.js"></script>
</body>
</html>
