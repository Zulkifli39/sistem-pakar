<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit();
}
$namaPengguna = $_SESSION['nama'] ?? 'Pengguna';
$rolePengguna = $_SESSION['role'] ?? '';
?>
<style>
    .custom-header {
        background-color: #ffffff;
        border-bottom: 1px solid #ddd;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .header-left {
        display: flex;
        align-items: center;
        cursor: pointer;
    }
    .header-left img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 10px;
    }
    .app-name {
        font-weight: bold;
        font-size: 16px;
    }
    /* Drawer Styles */
    .profile-drawer {
        height: 100%;
        width: 0;
        position: fixed;
        z-index: 1200;
        top: 0;
        left: 0;
        background-color: white;
        overflow-x: hidden;
        transition: 0.3s;
        padding-top: 60px;
        box-shadow: 2px 0 8px rgba(0,0,0,0.2);
    }
    .profile-drawer a {
        padding: 10px 20px;
        text-decoration: none;
        font-size: 16px;
        color: #333;
        display: block;
        transition: 0.2s;
    }
    .profile-drawer a:hover {
        background-color: #f1f1f1;
    }
    .drawer-header {
        padding: 15px 20px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }
    .drawer-header strong {
        display: block;
    }
</style>

<!-- HEADER -->
<div class="custom-header">
    <div class="header-left" onclick="openProfileDrawer()">
        <img src="../assets/profile-default.png" alt="Profile">
        <div>
            <div><?= htmlspecialchars($namaPengguna); ?></div>
            <small class="text-muted"><?= ucfirst($rolePengguna); ?></small>
        </div>
    </div>
    <div class="app-name">Sistem Pakar</div>
</div>

<!-- PROFILE DRAWER -->
<div id="profileDrawer" class="profile-drawer">
    <div class="drawer-header">
        <strong><?= htmlspecialchars($namaPengguna); ?></strong>
        <small><?= ucfirst($rolePengguna); ?></small>
    </div>
    <a href="../ubah_username.php">✏ Ubah Username</a>
    <a href="../ubah_password.php">🔒 Ubah Password</a>
    <a href="../profil.php">👤 Lihat Profil</a>
    <a href="../logout.php" style="color:red;">🚪 Logout</a>
</div>

<script>
function openProfileDrawer() {
    document.getElementById("profileDrawer").style.width = "250px";
}
function closeProfileDrawer() {
    document.getElementById("profileDrawer").style.width = "0";
}

// Tutup drawer jika klik di luar area
document.addEventListener("click", function(event) {
    let drawer = document.getElementById("profileDrawer");
    if (!event.target.closest(".header-left") && !event.target.closest(".profile-drawer")) {
        closeProfileDrawer();
    }
});
</script>
