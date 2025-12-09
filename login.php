<?php
session_start();
$error = '';
if(isset($_POST['login'])){
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    include 'koneksi.php';
    
    // Cek di tabel admin
    $sql = "SELECT * FROM tb_admin WHERE username = '$user'";
    $result = mysqli_query($koneksi, $sql);
    
    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if(password_verify($pass, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            header("Location: admin/admin_dashboard.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        // Cek di tabel user biasa
        $sql = "SELECT * FROM tb_user WHERE username = '$user'";
        $result = mysqli_query($koneksi, $sql);
        
        if(mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            if(password_verify($pass, $row['password'])) {
                $_SESSION['user'] = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Football Press</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <main class="form-container">
    <form class="login-form" method="post" action="">
    <h2>Login</h2>

    <?php if($error): ?>
    <p style="color:red;text-align:center;"><?= $error; ?></p>
    <?php endif; ?>
    <div class="input-box">
    <img src="ICON/username.png" alt="User Icon">
    <input type="text" name="username" placeholder="Username" required>
    </div>

    <div class="input-box">
    <img src="ICON/Password.svg" alt="Password Icon">
    <input type="password" name="password" placeholder="Password" required>
    </div>

    <a href="#" class="forgot">Forgot Password?</a>
    <button type="submit" name="login" class="btn-register">Login</button>

    <p>Don't have an account? <a href="register.php">Sign Up</a></p>
    </form>
    </main>

    <footer>
    <div class="footer-content">
    <p>Kontak | Media Sosial | © <?= date("Y"); ?> Football Update</p>
    </div>
    </footer>
</body>
</html>