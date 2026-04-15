<?php
/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : kirim_pesan.php (CORE MESSAGING ENGINE)
 * DESCRIPTION  : Mesin pengolah pesan terpusat untuk Pasien dan Ahli Gizi.
 * ==========================================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Sertakan Koneksi Database
// Pastikan file koneksi.php berada di folder yang sama dengan file ini
include 'koneksi.php';

// 2. Validasi Metode Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Tangkap dan Bersihkan Data (Cegah SQL Injection)
    $isi_pesan     = mysqli_real_escape_string($koneksi, $_POST['isi_pesan']);
    $id_penerima   = mysqli_real_escape_string($koneksi, $_POST['id_penerima']);
    $role_pengirim = mysqli_real_escape_string($koneksi, $_POST['role_pengirim']);
    $url_kembali   = $_POST['kembali_ke']; 

    // 4. Identifikasi ID Pengirim Berdasarkan Sesi Login
    $id_pengirim = 0;
    
    if ($role_pengirim === 'pasien') {
        // Ambil ID dari sesi pasien
        $id_pengirim = isset($_SESSION['id_pasien']) ? $_SESSION['id_pasien'] : 0;
    } elseif ($role_pengirim === 'ahli_gizi') {
        // Ambil ID dari sesi ahli gizi
        $id_pengirim = isset($_SESSION['id_ahli_gizi']) ? $_SESSION['id_ahli_gizi'] : 0;
    }

    // 5. Validasi Akhir Sebelum Simpan
    // Pesan tidak boleh kosong dan pengirim harus teridentifikasi (sudah login)
    if ($id_pengirim != 0 && !empty(trim($isi_pesan))) {
        
        // Query Insert ke tabel 'pesan'
        $query_insert = "INSERT INTO pesan (id_pengirim, id_penerima, role_pengirim, isi_pesan) 
                         VALUES ('$id_pengirim', '$id_penerima', '$role_pengirim', '$isi_pesan')";
        
        $eksekusi = mysqli_query($koneksi, $query_insert);

        if (!$eksekusi) {
            // Jika terjadi error database, tampilkan pesannya untuk debug
            die("Error Database: " . mysqli_error($koneksi));
        }
    }

    // 6. Redirect Otomatis
    // Melempar user kembali ke halaman asal (pasien/chat_room.php atau ahli_gizi/chat_room.php)
    header("Location: " . $url_kembali);
    exit();

} else {
    // Jika file diakses langsung tanpa melalui form POST
    header("Location: index.php");
    exit();
}
?>