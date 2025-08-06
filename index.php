<?php
include 'config.php';
session_start();
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital SMKN 5 LUWU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/smkn5luwu.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.6);
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease-in-out;
        }
        .card:hover {
            transform: scale(1.01);
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
        }
        .brand-logo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <div class="bg-overlay"></div>

    <div class="d-flex justify-content-center align-items-center vh-100 position-relative">
        <div class="card p-5" style="width: 100%; max-width: 1000px; z-index: 10;">
           
            <div class="d-grid gap-3">
            <a href="login.php?role=admin" class="btn btn-primary btn-login">Masuk Sebagai Admin</a>
            <a href="login.php?role=siswa" class="btn btn-success btn-login">Masuk Sebagai Pengunjung</a>
            </div>
        </div>
    </div>  
</body>
</html>i