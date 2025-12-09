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
    <title>Tambah Klub | Football Press</title>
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
            <h3>Tambah Klub</h3>
            <div class="form-login">
                <form action="club-proses.php" method="post" enctype="multipart/form-data">
                    <label for="nama_klub">Nama Klub</label>
                    <input class="input" type="text" name="nama_klub" id="nama_klub" placeholder="Nama Klub" required>
                    
                    <label for="negara">Negara</label>
                    <input class="input" type="text" name="negara" id="negara" placeholder="Negara" required>
                    
                    <label for="liga">Liga</label>
                    <input class="input" type="text" name="liga" id="liga" placeholder="Liga" required>
                    
                    <label for="logo">Logo Klub</label>
                    <input type="file" name="logo" id="logo" accept="image/*" required>
                    <small>Format: JPG, JPEG, PNG | Max: 2MB</small>
                    
                    <button type="submit" class="btn-simpan" name="simpan">Simpan</button>
                    <button type="button" class="btn-simpan" style="background: #6c757d;" onclick="window.location.href='club.php'">Batal</button>
                </form>
            </div>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>