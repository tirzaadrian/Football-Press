<?php
session_start();
if(isset($_POST['daftar'])){
    include 'koneksi.php';
    
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validasi input
    if(empty($email) || empty($username) || empty($password) || empty($nama)) {
        echo "<script>alert('Pastikan Anda Mengisi Semua Data'); window.location='register.php';</script>";
    } elseif ($_POST['password'] !== $confirm_password) {
        echo "<script>alert('Konfirmasi Password tidak sesuai'); window.location='register.php';</script>";
    } else {
        $sql = "INSERT INTO tb_user (nama, username, email, password) VALUES ('$nama', '$username', '$email', '$password')";
        
        if(mysqli_query($koneksi, $sql)) {
            echo "<script>alert('Registrasi sukses. Silakan login.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat registrasi'); window.location='register.php';</script>";
        }
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Register - Football Press</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body class="auth-page">
    <main class="form-container">
    <form class="register-form" method="post" action="">
    <h2>Register</h2>

    <div class="input-box">
    <img src="ICON/username.png" alt="Username Icon" />
    <input type="text" name="nama" placeholder="Nama Lengkap" required />
    </div>

    <div class="input-box">
    <img src="ICON/username.png" alt="Username Icon" />
    <input type="text" name="username" placeholder="Username" required />
    </div>

    <div class="input-box">
    <img src="ICON/emailll.jpg" alt="Email Icon" />
    <input type="email" name="email" placeholder="Email" required />
    </div>

    <div class="input-box">
    <img src="ICON/Password.svg" alt="Password Icon" />
    <input type="password" name="password" placeholder="Password" required />
    </div>

    <div class="input-box">
    <img src="ICON/Confirm Password.svg" alt="Confirm Password Icon" />
    <input type="password" name="confirm_password" placeholder="Confirm Password" required />
    </div>

    <button type="submit" name="daftar" class="btn-register">Register Now</button>
    <p>Have an account? <a href="login.php">Login</a></p>
    </form>
</main>

    <footer>
    <div class="footer-content">
    <p>@ <?= date("Y"); ?> Football Update | Kontak | Media Social</p>
    </div>
    </footer>
</body>
</html>