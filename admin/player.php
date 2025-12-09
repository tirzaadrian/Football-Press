<?php
session_start();
if (!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}
include '../koneksi.php';

// Read data pemain dari database
$sql = "SELECT p.*, k.nama_klub FROM tb_pemain p LEFT JOIN tb_klub k ON p.klub_id = k.id";
$result = mysqli_query($koneksi, $sql);

// Handle delete
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql_delete = "DELETE FROM tb_pemain WHERE id = $id";
    if(mysqli_query($koneksi, $sql_delete)) {
        header("Location: player.php?pesan=hapus");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pemain | Football Press</title>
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
            <h3>Data Pemain</h3>
            <button class="btn-tambah" onclick="window.location.href='player-entry.php'">+ Tambah Pemain</button>
            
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
            
            <table class="table-data">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Klub</th>
                        <th>Posisi</th>
                        <th>Usia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($result) > 0) { 
                        while($data = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td><img src="../PLAYER/<?= $data['foto']; ?>" width="60" height="60" style="object-fit: cover; border-radius: 8px;" /></td>
                        <td><?= $data['nama_pemain']; ?></td>
                        <td><?= $data['nama_klub']; ?></td>
                        <td><?= $data['posisi']; ?></td>
                        <td><?= $data['usia']; ?> tahun</td>
                        <td>
                            <a href="player-edit.php?id=<?= $data['id']; ?>" class="edit">Edit</a>
                            <a href="player.php?hapus=<?= $data['id']; ?>" class="hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else { 
                    ?>
                    <tr><td colspan="6" align="center">Data Kosong</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
    <script src="../js/script.js"></script>
</body>
</html>