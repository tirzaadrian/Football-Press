<?php
// header.php - dipakai hanya pada index.php & dashboard.php
// Jangan start session lagi di file lain kalau sudah include header di dashboard/index
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Football Press</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <!-- Header -->
  <header>
    <div class="logo">
      Football<span>Press</span>
      <span class="brand">
        <img src="ICON/Bola.png" alt="Logo Football Press" class="footer-logo" />
      </span>
    </div>

    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Topik apa yang anda cari?" />
      <img src="ICON/image 1.png" alt="Search Icon" class="search-icon" id="searchBtn" />
    </div>

    <nav>
      <button id="toggleTheme">🌓 Ubah Tema</button>
      <a href="index.php">Home</a>
      <a href="#" id="aboutBtn">About</a>
      <?php if(isset($_SESSION['user']) || isset($_SESSION['admin'])): ?>
        <?php if(isset($_SESSION['admin'])): ?>
          <a href="admin/admin_dashboard.php">Admin</a>
        <?php endif; ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="login.php" id="loginBtn">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </header>
