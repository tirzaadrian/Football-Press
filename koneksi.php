<?php
$servername = 'localhost';
$username = 'root';
$password = ''; // sesuaikan dengan password MySQL Anda
$database = 'db_footballpress';

// membuat koneksi
$koneksi = mysqli_connect($servername, $username, $password, $database);

// mengecek koneksi
if(!$koneksi) {
    die('Connection Failed:' . mysqli_connect_error());
}
?>