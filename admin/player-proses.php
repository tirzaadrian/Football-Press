<?php
include '../koneksi.php';

function uploadFoto() {
    $nameFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if($error == 4) {
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $nameFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if(!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>
        alert('File Harus Berupa Gambar (jpg, jpeg, png)');
        window.location = 'player-entry.php';
        </script>";
        return false;
    }

    // cek ukuran file (max 2MB)
    if($ukuranFile > 2000000) {
        echo "<script>
        alert('Ukuran gambar terlalu besar (Max 2MB)');
        window.location = 'player-entry.php';
        </script>";
        return false;
    }

    // generate nama file baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    // pindahkan file
    move_uploaded_file($tmpName, '../PLAYER/'. $namaFileBaru);
    return $namaFileBaru;
}

if(isset($_POST['simpan'])) {
    $nama_pemain = $_POST['nama_pemain'];
    $klub_id = $_POST['klub_id'];
    $posisi = $_POST['posisi'];
    $usia = $_POST['usia'];
    
    $foto = uploadFoto();
    if(!$foto) {
        echo "<script>
        alert('Foto harus diupload');
        window.location = 'player-entry.php';
        </script>";
        exit;
    }

    $sql = "INSERT INTO tb_pemain (nama_pemain, klub_id, posisi, usia, foto) 
            VALUES ('$nama_pemain', '$klub_id', '$posisi', '$usia', '$foto')";

    if(mysqli_query($koneksi, $sql)) {
        header("Location: player.php?pesan=sukses");
    } else {
        echo "<script>
        alert('Terjadi Kesalahan: ". mysqli_error($koneksi) ."');
        window.location = 'player-entry.php';
        </script>";
    }
} elseif(isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama_pemain = $_POST['nama_pemain'];
    $klub_id = $_POST['klub_id'];
    $posisi = $_POST['posisi'];
    $usia = $_POST['usia'];
    $fotoLama = $_POST['fotoLama'];
    
    // cek apakah user pilih gambar baru atau tidak
    if($_FILES['foto']['error'] === 4) {
        $foto = $fotoLama;
    } else {
        // hapus foto lama
        if(file_exists('../PLAYER/'. $fotoLama)) {
            unlink('../PLAYER/'. $fotoLama);
        }
        $foto = uploadFoto();
        if(!$foto) {
            echo "<script>
            alert('Error upload foto');
            window.location = 'player-edit.php?id=$id';
            </script>";
            exit;
        }
    }

    $sql = "UPDATE tb_pemain SET
            nama_pemain = '$nama_pemain',
            klub_id = '$klub_id',
            posisi = '$posisi',
            usia = '$usia',
            foto = '$foto'
            WHERE id = $id";

    if(mysqli_query($koneksi, $sql)) {
        header("Location: player.php?pesan=edit");
    } else {
        echo "<script>
        alert('Terjadi Kesalahan: ". mysqli_error($koneksi) ."');
        window.location = 'player-edit.php?id=$id';
        </script>";
    }
} else {
    header('location: player.php');
}
?>