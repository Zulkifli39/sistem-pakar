<?php
include '../config.php';
session_start();

// Cek login dan role
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'bidan') {
    header("Location: ../login.php");
    exit();
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Bidan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include '../includes/header.php'; ?>

<div class="container py-4">
    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?> (Bidan)</h1>
    <p>Anda berhasil login sebagai <strong>Bidan</strong>.</p>
    <hr>
    <ul>
        <li><a href="kelola_data.php">Kelola Data Penyakit & Gejala</a></li>
    </ul>
</div>
</body>
</html>
