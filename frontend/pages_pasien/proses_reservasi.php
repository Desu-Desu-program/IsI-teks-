<?php
session_start();
include '../koneksi.php';

// Keamanan
if (!isset($_SESSION['status']) || $_SESSION['role'] !== "pasien") {
    echo "<script>alert('Akses Ilegal!'); window.location.href='../login.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pasien = $_SESSION['id_pasien'];
    $id_jadwal = mysqli_real_escape_string($koneksi, $_POST['id_jadwal']); // Menangkap ID Slot
    $tujuan    = mysqli_real_escape_string($koneksi, $_POST['tujuan_konsultasi']);
    $keluhan   = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

    // Gabungkan teks
    $catatan_lengkap = "Tujuan Utama: " . $tujuan . "\nCatatan Pasien: " . ($keluhan ? $keluhan : "Tidak ada keluhan khusus.");

    // 1. CARI TAHU INFO DARI ID JADWAL YANG DIPILIH
    $cek_jadwal = mysqli_query($koneksi, "
        SELECT j.tanggal, j.jam_mulai, j.jam_selesai, a.nama_ahli_gizi 
        FROM jadwal_praktek j
        JOIN ahli_gizi a ON j.id_ahli_gizi = a.id_ahli_gizi
        WHERE j.id_jadwal = '$id_jadwal' AND j.status_jadwal = 'Tersedia'
    ");

    // Jika jadwalnya masih ada (belum direbut orang sekian detik yang lalu)
    if (mysqli_num_rows($cek_jadwal) > 0) {
        $data_jadwal = mysqli_fetch_assoc($cek_jadwal);
        
        $tanggal = $data_jadwal['tanggal'];
        $waktu_lengkap = $data_jadwal['jam_mulai'] . " - " . $data_jadwal['jam_selesai'];
        $ahli_gizi = $data_jadwal['nama_ahli_gizi'];
        $status_awal = "Menunggu Validasi";

        // MULAI TRANSAKSI DATABASE (Wajib agar tidak error bentrok)
        mysqli_begin_transaction($koneksi);
        try {
            // A. Masukkan data ke tabel riwayat reservasi
            $query_simpan = "INSERT INTO reservasi_2 (id_pasien, ahli_gizi, tanggal_reservasi, waktu_reservasi, keluhan, status) 
                             VALUES ('$id_pasien', '$ahli_gizi', '$tanggal', '$waktu_lengkap', '$catatan_lengkap', '$status_awal')";
            mysqli_query($koneksi, $query_simpan);

            // B. KUNCI JADWALNYA! Ubah status jadi 'Booked' agar hilang dari dropdown
            $query_update = "UPDATE jadwal_praktek SET status_jadwal = 'Booked' WHERE id_jadwal = '$id_jadwal'";
            mysqli_query($koneksi, $query_update);

            // Simpan permanen
            mysqli_commit($koneksi);

            echo "<script>
                    alert('Berhasil! Slot waktu telah Anda amankan. Menunggu validasi Admin.');
                    window.location.href = 'profil.php'; 
                  </script>";

        } catch (Exception $e) {
            mysqli_rollback($koneksi); // Batalkan jika ada yang error
            echo "<script>alert('Gagal sistem: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        }

    } else {
        // Jika keduluan diklik orang lain
        echo "<script>alert('Maaf, jadwal ini baru saja diambil oleh pasien lain! Silakan pilih jadwal lain.'); window.history.back();</script>";
    }
}
?>