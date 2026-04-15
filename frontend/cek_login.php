<?php
/**
 * ==========================================================================================
 * PROJECT      : TEFA NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : cek_login.php
 * DESKRIPSI    : Proses autentikasi multi-user (Admin, Ahli Gizi, Pasien).
 * ==========================================================================================
 */

session_start();
include 'koneksi.php';

// 1. Ambil data dari form login
$email    = mysqli_real_escape_string($koneksi, $_POST['email']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// =========================================================
// 2. CEK LOGIN SEBAGAI ADMIN
// =========================================================
$query_admin = mysqli_query($koneksi, "SELECT * FROM admin WHERE email_admin = '$email' AND password = '$password'");
$cek_admin   = mysqli_num_rows($query_admin);

if ($cek_admin > 0) {
    $data = mysqli_fetch_assoc($query_admin);
    $_SESSION['id_admin'] = $data['id_admin'];
    $_SESSION['nama']     = $data['nama_admin'];
    $_SESSION['role']     = "admin";
    $_SESSION['status']   = "login";
    header("Location: admin/dashboard.php");
    exit();
}

// =========================================================
// 3. CEK LOGIN SEBAGAI AHLI GIZI (DIETISIEN)
// =========================================================
$query_gizi = mysqli_query($koneksi, "SELECT * FROM ahli_gizi WHERE email_ahli_gizi = '$email' AND password = '$password'");
$cek_gizi   = mysqli_num_rows($query_gizi);

if ($cek_gizi > 0) {
    $data = mysqli_fetch_assoc($query_gizi);
    
    // KUNCI UTAMA: Daftarkan id_ahli_gizi agar header_gizi.php tidak error
    $_SESSION['id_ahli_gizi'] = $data['id_ahli_gizi']; 
    $_SESSION['nama']         = $data['nama_ahli_gizi'];
    $_SESSION['role']         = "ahli_gizi";
    $_SESSION['status']       = "login";
    
    header("Location: ahli_gizi/dashboard.php");
    exit();
}

// =========================================================
// 4. CEK LOGIN SEBAGAI PASIEN
// =========================================================
$query_pasien = mysqli_query($koneksi, "SELECT * FROM pasien WHERE email_pasien = '$email' AND password = '$password'");
$cek_pasien   = mysqli_num_rows($query_pasien);

if ($cek_pasien > 0) {
    $data = mysqli_fetch_assoc($query_pasien);
    
    $_SESSION['id_pasien'] = $data['id_pasien'];
    $_SESSION['nama']      = $data['nama_lengkap'];
    $_SESSION['role']      = "pasien";
    $_SESSION['status']    = "login";
    
    header("Location: pages_pasien/beranda.php");
    exit();
}

// =========================================================
// 5. JIKA TIDAK DITEMUKAN (GAGAL LOGIN)
// =========================================================
else {
    echo "<script>alert('Login Gagal! Email atau Kata Sandi salah.'); window.location.href='login.php';</script>";
}
?>