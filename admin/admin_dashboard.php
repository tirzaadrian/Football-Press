<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Football Press Admin</title>
    <link rel="stylesheet" href="./css/admin_footballPress.css">
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class='bx bx-football'></i>
            <span class="logo_name">Football Press</span>
        </div>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php" class="active">
                <i class="bx bx-grid-alt"></i>
                <span class="links_name">Dashboard</span>
            </a></li>
            <li><a href="club.php">
                <i class="bx bx-group"></i>
                <span class="links_name">Data Klub</span>
            </a></li>
            <li><a href="player.php">
                <i class="bx bx-user"></i>
                <span class="links_name">Data Pemain</span>
            </a></li>
            <li><a href="../logout.php">
                <i class="bx bx-log-out"></i>
                <span class="links_name">Logout</span>
            </a></li>
        </ul>
    </div>

    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <i class='bx bx-menu sidebarBtn'></i>
            </div>
            <div class="profile-details">
                <span class="admin_name">Admin: <?= $_SESSION['admin']; ?></span>
            </div>
        </nav>
        <div class="home-content">
    <h1>Selamat Datang di Dashboard Admin</h1>
    <p>Halo <?= $_SESSION['admin']; ?>, selamat datang di sistem administrasi Football Press.</p>
    
    <div class="stats">
        <div class="stat-card">
            <i class="bx bx-group"></i>
            <h4>Total Klub</h4>
            <p>
                <?php
                include '../koneksi.php';
                $sql = "SELECT COUNT(*) as total FROM tb_klub";
                $result = mysqli_query($koneksi, $sql);
                $data = mysqli_fetch_assoc($result);
                echo $data['total'];
                ?>
            </p>
        </div>
        <div class="stat-card">
            <i class="bx bx-user"></i>
            <h4>Total Pemain</h4>
            <p>
                <?php
                $sql = "SELECT COUNT(*) as total FROM tb_pemain";
                $result = mysqli_query($koneksi, $sql);
                $data = mysqli_fetch_assoc($result);
                echo $data['total'];
                ?>
            </p>
        </div>
        <div class="stat-card">
            <i class="bx bx-user-circle"></i>
            <h4>Total User</h4>
            <p>
                <?php
                $sql = "SELECT COUNT(*) as total FROM tb_user";
                $result = mysqli_query($koneksi, $sql);
                $data = mysqli_fetch_assoc($result);
                echo $data['total'];
                ?>
            </p>
        </div>
        <div class="stat-card">
            <i class="bx bx-football"></i>
            <h4>Total Admin</h4>
            <p>
                <?php
                $sql = "SELECT COUNT(*) as total FROM tb_admin";
                $result = mysqli_query($koneksi, $sql);
                $data = mysqli_fetch_assoc($result);
                echo $data['total'];
                ?>
            </p>
        </div>
    </div>

    <!-- Tombol Export PDF -->
    <div style="margin-top: 30px; display: flex; gap: 15px; flex-wrap: wrap;">
        <button class="btn-tambah" onclick="window.location.href='export-club-pdf.php'" style="display: flex; align-items: center; gap: 8px;">
            <i class='bx bx-download'></i> Export Data Klub (PDF)
        </button>
    </div>
</div>
    <script src="../js/script.js"></script>
</body>
</html>