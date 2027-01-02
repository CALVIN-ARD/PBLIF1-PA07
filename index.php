<?php
session_start();
// Tidak ada halaman awal: langsung ke login, atau dashboard kalau sudah login
header("Location: " . (isset($_SESSION['username']) ? "dashboard.php" : "login.php"));
exit();
?>
