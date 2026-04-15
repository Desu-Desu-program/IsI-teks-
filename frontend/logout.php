<?php
/**
 * FILE: ncc/frontend/logout.php
 * DESKRIPSI: Membersihkan seluruh sesi login hingga tuntas.
 */
session_start();

// Kosongkan array sesi
$_SESSION = array();

// Hancurkan cookie sesi jika browser menggunakannya
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan sesi di server
session_destroy();

// Kembalikan user ke gerbang utama (otomatis masuk ke halaman pengunjung)
header("Location: index.php");
exit();
?>