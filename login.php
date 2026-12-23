<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $user = mysqli_real_escape_string($koneksi, trim($user));
    $pass = md5($pass);

    $data = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$user' AND password='$pass'");
    $row = mysqli_fetch_array($data);
    if (mysqli_num_rows($data) > 0) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Iuran Kas Kelas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-halaman">
  <div class="login-kotak">
    <img src="logo.svg" alt="Logo">
    <h1>Aplikasi Pengelolaan Iuran Kas Kelas</h1>
    <h2>Login</h2>

    <?php if (isset($error)) : ?>
      <p class="pesan"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- Form dikirim ke file ini sendiri -->
    <form method="POST" action="">
      <label for="user">Username</label>
      <input type="text" id="user" name="user" placeholder="Username" required>

      <label for="pass">Password</label>
      <input type="password" id="pass" name="pass" placeholder="Password" required>

      <button type="submit" name="login" class="tombol">Login</button>
    </form>
    <a href="index.php" class="kembali">Kembali</a>
  </div>
</div>

</body>
</html>
