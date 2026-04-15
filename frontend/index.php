<?php
/**
 * FILE: ncc/frontend/index.php
 * DESKRIPSI: Auto-Redirect untuk mengatur lalu lintas user berdasarkan status login.
 */
session_start();

// Cek apakah user SUDAH login
if (isset($_SESSION['status']) && $_SESSION['status'] === "login") {
    $role = $_SESSION['role'];
    
    // Arahkan ke dashboard masing-masing sesuai role
    if ($role === "admin") {
        header("Location: admin/dashboard.php");
    } elseif ($role === "ahli_gizi") {
        header("Location: ahli_gizi/dashboard.php");
    } elseif ($role === "pasien") {
        header("Location: pages_pasien/beranda.php");
    }
    exit();
}

// Jika BELUM login, arahkan ke halaman pengunjung (default)
header("Location: pages_pengunjung/beranda.php");
exit();
?>