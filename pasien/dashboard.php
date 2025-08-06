<?php
include '../config.php';
session_start();

// Cek apakah sudah login dan rolenya pasien
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'pasien') {
    header("Location: ../login.php");
    exit();
}

$nama = $_SESSION['nama'];
$username = $_SESSION['username'];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eef2f7;
        }
        .card {
            border-radius: 15px;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<?php include '../includes/header_pasien.php'; ?>

<div class="container py-5">
    <div class="text-center mb-4">
        <h2>Selamat Datang, <?= htmlspecialchars($nama); ?> 👋</h2>
        <p class="text-muted">Anda login sebagai <strong>Pasien</strong></p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4 shadow-sm text-center">
                <h5 class="text-success">🩺 Mulai Diagnosis</h5>
                <p class="text-muted">Lakukan diagnosis berdasarkan gejala Anda.</p>
                <a href="../pages/index.php" class="btn btn-success">Mulai</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm text-center">
                <h5 class="text-primary">👤 Profil Saya</h5>
                <p class="text-muted">Lihat dan perbarui data profil Anda.</p>
                <a href="../profil.php" class="btn btn-primary">Lihat Profil</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow-sm text-center">
                <h5 class="text-warning">📜 Riwayat Diagnosis</h5>
                <p class="text-muted">Lihat hasil diagnosis sebelumnya.</p>
                <a href="../riwayat.php" class="btn btn-warning">Lihat Riwayat</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
