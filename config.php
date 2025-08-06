<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "penyakit_bayi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

// Tambahkan konstanta BASE_URL jika belum didefinisikan
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/penyakit_bayi/');
}
?>