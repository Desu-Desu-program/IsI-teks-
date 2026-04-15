<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ncc"; // Pastikan nama database Anda sama

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>