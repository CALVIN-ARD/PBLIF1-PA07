<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kas_kelas"; //Nama Database
// melakukan koneksi ke db
$koneksi = mysqli_connect($host, $user, $pass, $db);
if(!$koneksi) {
    die("Gagal konek: " . mysqli_connect_error());
}
?>
