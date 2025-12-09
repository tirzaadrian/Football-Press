<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

$id = $_GET['id'];
$sql = "SELECT * FROM tb_pemain WHERE id = $id";
$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

// Ambil data klub untuk dropdown
$sql_klub = "SELECT * FROM tb_klub";
$result_klub = mysqli_query($koneksi, $sql_klub);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pemain | Football Press</title>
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
            <h3>Edit Pemain</h3>
            <div class="form-login">
                <form action="player-proses.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">
                    <input type="hidden" name="fotoLama" value="<?= $data['foto']; ?>">
                    
                    <label for="nama_pemain">Nama Pemain</label>
                    <input class="input" type="text" name="nama_pemain" id="nama_pemain" value="<?= $data['nama_pemain']; ?>" required>
                    
                    <label for="klub_id">Klub</label>
                    <select class="input" name="klub_id" id="klub_id" required>
                        <option value="">Pilih Klub</option>
                        <?php 
                        mysqli_data_seek($result_klub, 0);
                        while($klub = mysqli_fetch_assoc($result_klub)): 
                        ?>
                        <option value="<?= $klub['id']; ?>" <?= $klub['id'] == $data['klub_id'] ? 'selected' : ''; ?>>
                            <?= $klub['nama_klub']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                    
                    <label for="posisi">Posisi</label>
                    <input class="input" type="text" name="posisi" id="posisi" value="<?= $data['posisi']; ?>" required>
                    
                    <label for="usia">Usia</label>
                    <input class="input" type="number" name="usia" id="usia" value="<?= $data['usia']; ?>" min="15" max="50" required>
                    
                    <label for="foto">Foto Pemain</label>
                    <input type="file" name="foto" id="foto" accept="image/*">
                    <small>Kosongkan jika tidak ingin mengubah foto</small>
                    <div style="margin-top: 10px;">
                        <img src="../PLAYER/<?= $data['foto']; ?>" width="100" style="border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                    </div>

                    <button type="submit" class="btn-simpan" name="edit">Update</button>
                    <button type="button" class="btn-simpan" style="background: #6c757d;" onclick="window.location.href='player.php'">Batal</button>
                </form>
            </div>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>