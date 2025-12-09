<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

// Ambil data klub untuk dropdown
$sql_klub = "SELECT * FROM tb_klub";
$result_klub = mysqli_query($koneksi, $sql_klub);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pemain | Football Press</title>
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
            <li><a href="admin_dashboard.php"><i class='bx bx-grid-alt'></i><span class="links_name">Dashboard</span></a></li>
            <li><a href="club.php"><i class='bx bx-group'></i><span class="links_name">Data Klub</span></a></li>
            <li><a href="player.php" class="active"><i class='bx bx-user'></i><span class="links_name">Data Pemain</span></a></li>
            <li><a href="../logout.php"><i class='bx bx-log-out'></i><span class="links_name">Logout</span></a></li>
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
            <h3>Tambah Pemain</h3>
            <div class="form-login">
                <form action="player-proses.php" method="post" enctype="multipart/form-data">
                    <label for="nama_pemain">Nama Pemain</label>
                    <input class="input" type="text" name="nama_pemain" id="nama_pemain" placeholder="Nama Pemain" required>
                    
                    <label for="klub_id">Klub</label>
                    <select class="input" name="klub_id" id="klub_id" required>
                        <option value="">Pilih Klub</option>
                        <?php while($klub = mysqli_fetch_assoc($result_klub)): ?>
                        <option value="<?= $klub['id']; ?>"><?= $klub['nama_klub']; ?></option>
                        <?php endwhile; ?>
                    </select>
                    
                    <label for="posisi">Posisi</label>
                    <input class="input" type="text" name="posisi" id="posisi" placeholder="Posisi (e.g., Striker, Midfielder)" required>
                    
                    <label for="usia">Usia</label>
                    <input class="input" type="number" name="usia" id="usia" placeholder="Usia" min="15" max="50" required>
                    
                    <label for="foto">Foto Pemain</label>
                    <input type="file" name="foto" id="foto" accept="image/*" required>
                    <small>Format: JPG, JPEG, PNG | Max: 2MB</small>

                    <button type="submit" class="btn-simpan" name="simpan">Simpan</button>
                    <button type="button" class="btn-simpan" style="background: #6c757d;" onclick="window.location.href='player.php'">Batal</button>
                </form>
            </div>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>