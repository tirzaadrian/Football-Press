<?php
include '../koneksi.php';

function uploadLogo() {
    $namaFile = $_FILES['logo']['name'];
    $ukuranFile = $_FILES['logo']['size'];
    $error = $_FILES['logo']['error'];
    $tmpName = $_FILES['logo']['tmp_name'];
    
    // cek apakah tidak ada gambar yang diupload
    if($error === 4) {
        echo "<script>
            alert('Logo Harus Diisi');
            window.location = 'club-entry.php';
        </script>";
        return false;
    }
    
    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    
    if(!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
            alert('File Harus Berupa Gambar (jpg, jpeg, png)');
            window.location = 'club-entry.php';
        </script>";
        return false;
    }
    
    // cek ukuran file (max 2MB)
    if($ukuranFile > 2000000) {
        echo "<script>
            alert('Ukuran gambar terlalu besar (Max 2MB)');
            window.location = 'club-entry.php';
        </script>";
        return false;
    }
    
    // generate nama file baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;
    
    // pindahkan file
    move_uploaded_file($tmpName, '../CLUB/' . $namaFileBaru);
    return $namaFileBaru;
}

if(isset($_POST['simpan'])) {
    $nama_klub = $_POST['nama_klub'];
    $negara = $_POST['negara'];
    $liga = $_POST['liga'];
    
    $logo = uploadLogo();
    if(!$logo) {
        exit;
    }
    
    $sql = "INSERT INTO tb_klub (nama_klub, negara, liga, logo) VALUES ('$nama_klub', '$negara', '$liga', '$logo')";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>
            alert('Data Klub Berhasil Ditambahkan');
            window.location = 'club.php?pesan=sukses';
        </script>";
    } else {
        echo "<script>
            alert('Terjadi Kesalahan: " . mysqli_error($koneksi) . "');
            window.location = 'club-entry.php';
        </script>";
    }
    
} elseif(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama_klub = $_POST['nama_klub'];
    $negara = $_POST['negara'];
    $liga = $_POST['liga'];
    $logoLama = $_POST['logoLama'];
    
    // cek apakah user pilih gambar baru atau tidak
    if($_FILES['logo']['error'] === 4) {
        $logo = $logoLama;
    } else {
        // hapus logo lama
        if(file_exists('../CLUB/' . $logoLama)) {
            unlink('../CLUB/' . $logoLama);
        }
        $logo = uploadLogo();
        if(!$logo) {
            exit;
        }
    }
    
    $sql = "UPDATE tb_klub SET 
            nama_klub = '$nama_klub', 
            negara = '$negara', 
            liga = '$liga', 
            logo = '$logo' 
            WHERE id = $id";
    
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>
            alert('Data Klub Berhasil Diubah');
            window.location = 'club.php?pesan=edit';
        </script>";
    } else {
        echo "<script>
            alert('Terjadi Kesalahan: " . mysqli_error($koneksi) . "');
            window.location = 'club-edit.php?id=$id';
        </script>";
    }
    
} elseif(isset($_POST['hapus'])) {
    $id = $_POST['id'];
    
    // ambil data logo
    $sql = "SELECT * FROM tb_klub WHERE id = $id";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    $logo = $row['logo'];
    
    // hapus file logo
    if(file_exists('../CLUB/' . $logo)) {
        unlink('../CLUB/' . $logo);
    }
    
    $sql = "DELETE FROM tb_klub WHERE id = $id";
    if(mysqli_query($koneksi, $sql)) {
        echo "<script>
            alert('Data Klub Berhasil Dihapus');
            window.location = 'club.php?pesan=hapus';
        </script>";
    } else {
        echo "<script>
            alert('Data Klub Gagal Dihapus: " . mysqli_error($koneksi) . "');
            window.location = 'club.php';
        </script>";
    }
} else {
    header('location: club.php');
}
?>