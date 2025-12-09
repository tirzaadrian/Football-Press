<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

// Read data dari database
$sql = "SELECT * FROM tb_klub";
$result = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Klub | Football Press</title>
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
            <h3>Data Klub</h3>
            <button class="btn-tambah" onclick="window.location.href='club-entry.php'">+ Tambah Klub</button>
            
            <?php
            if(isset($_GET['pesan'])) {
                $pesan = $_GET['pesan'];
                if($pesan == 'sukses') {
                    echo '<div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">Data berhasil disimpan!</div>';
                } elseif($pesan == 'hapus') {
                    echo '<div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">Data berhasil dihapus!</div>';
                } elseif($pesan == 'edit') {
                    echo '<div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">Data berhasil diubah!</div>';
                }
            }
            ?>
            <button class="btn-tambah" onclick="window.location.href='export-club-pdf.php'" style="background: #28a745; margin-left: 10px;">
    <i class='bx bx-download'></i> Export PDF
</button>
            <table class="table-data">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Nama Klub</th>
                        <th>Negara</th>
                        <th>Liga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) > 0) {
                        while($data = mysqli_fetch_assoc($result)) {
                            echo "
                            <tr>
                                <td><img src='../CLUB/{$data['logo']}' width='60' /></td>
                                <td>{$data['nama_klub']}</td>
                                <td>{$data['negara']}</td>
                                <td>{$data['liga']}</td>
                                <td>
                                    <a href='club-edit.php?id={$data['id']}' class='edit'>Edit</a>
                                    <a href='club-hapus.php?id={$data['id']}' class='hapus'>Hapus</a>
                                </td>
                            </tr>
                            ";
                        }
                    } else {
                        echo "<tr><td colspan='5' align='center'>Data Kosong</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>