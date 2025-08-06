<?php
include 'config.php';
session_start();

$error = '';

// Proses jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';

    if (!empty($username) && !empty($password) && !empty($role)) {
        $query = "SELECT * FROM users WHERE username = ? AND Password = ? AND role = ?";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("sss", $username, $password, $role);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();

                // Simpan session
                $_SESSION['id']       = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['role']     = $user['role'];

                // Redirect sesuai role
                if ($role === 'bidan') {
                    header("Location: bidan/dashboard.php");
                } elseif ($role === 'pasien') {
                    header("Location: pasien/dashboard.php");
                }
                exit();
            } else {
                $error = "Username atau password salah!";
            }
            $stmt->close();
        } else {
            $error = "Query gagal: " . $conn->error;
        }
    } else {
        $error = "Harap isi semua field!";
    }
}

$role = $_GET['role'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Sistem Pakar</title>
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
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
        }
    </style>
</head>
<body>
<div class="bg-overlay"></div>
<div class="container position-relative" style="z-index: 10;">
    <div class="row justify-content-center align-items-center vh-100">

        <?php if ($role === 'bidan'): ?>
            <div class="col-md-5 mb-4">
                <!-- Login Bidan -->
                <div class="card p-4">
                    <h4 class="text-center text-primary mb-3">Login Bidan</h4>
                    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <form method="POST">
                        <input type="hidden" name="role" value="bidan">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login Bidan</button>
                    </form>
                </div>
            </div>

        <?php elseif ($role === 'pasien'): ?>
            <div class="col-md-5">
                <!-- Login Pasien -->
                <div class="card p-4">
                    <h4 class="text-center text-success mb-3">Login Pasien</h4>
                    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <form method="POST">
                        <input type="hidden" name="role" value="pasien">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Login Pasien</button>
                    </form>
                </div>
            </div>

        <?php else: ?>
            <!-- Pilihan Role -->
            <div class="text-center text-white">
                <h3>Pilih jenis akun untuk login</h3>
                <a href="login.php?role=bidan" class="btn btn-primary m-2">Login Bidan</a>
                <a href="login.php?role=pasien" class="btn btn-success m-2">Login Pasien</a>
            </div>
        <?php endif; ?>

    </div>
</div>
</body>
</html>
