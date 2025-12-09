<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

if(!isset($_GET['id'])) {
    echo "<script>
        alert('Tidak ada ID yang Terdeteksi');
        window.location = 'club.php';
    </script>";
}

$sql = "SELECT * FROM tb_klub WHERE id = '$id'";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hapus Klub | Football Press</title>
    <link rel="stylesheet" href="./css/admin_footballPress.css">
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class='bx bx-football'></i>
            <span class="logo_name">Football Press</span>
        </div>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php">
                <i class='bx bx-grid-alt'></i>
                <span class="links_name">Dashboard</span>
            </a></li>
            <li><a href="club.php" class="active">
                <i class='bx bx-group'></i>
                <span class="links_name">Data Klub</span>
            </a></li>
            <li><a href="player.php">
                <i class='bx bx-user'></i>
                <span class="links_name">Data Pemain</span>
            </a></li>
            <li><a href="../logout.php">
                <i class='bx bx-log-out'></i>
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
            <h3>Hapus Klub</h3>
            <div class="form-login">
                <h4 style="text-align: center; color: #dc3545;">Apakah Anda yakin ingin menghapus data ini?</h4>
                
                <div style="text-align: center; margin: 20px 0;">
                    <img src="../CLUB/<?= $data['logo'] ?>" width="100" style="border: 1px solid #ddd; padding: 5px;">
                    <h4><?= $data['nama_klub'] ?></h4>
                    <p><?= $data['negara'] ?> - <?= $data['liga'] ?></p>
                </div>
                
                <form action="club-proses.php" method="post">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    
                    <div style="display: flex; gap: 10px; justify-content: center;">
                        <button type="submit" class="btn-simpan" name="hapus" style="background: #dc3545;">Ya, Hapus</button>
                        <button type="button" class="btn-simpan" style="background: #6c757d;" onclick="window.location.href='club.php'">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>