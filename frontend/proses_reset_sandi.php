<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['email_reset'];
    $otp_input = mysqli_real_escape_string($koneksi, $_POST['otp']);
    $pass_baru = mysqli_real_escape_string($koneksi, $_POST['pass_baru']);

    // 1. CEK APAKAH OTP COCOK DI DATABASE
    $cek_otp = mysqli_query($koneksi, "SELECT * FROM password_resets WHERE email='$email' AND otp='$otp_input'");

    if (mysqli_num_rows($cek_otp) > 0) {
        // JIKA OTP BENAR -> Lanjut ganti password
        $domain = end(explode('@', $email));
        $tabel = ""; $kolom = "";
        
        if ($domain === 'gmail.com') { $tabel = "pasien"; $kolom = "email_pasien"; }
        else if ($domain === 'adminnc.com') { $tabel = "admin"; $kolom = "email_admin"; }
        else if ($domain === 'ahligizincc.com') { $tabel = "ahli_gizi"; $kolom = "email_ahli_gizi"; }

        // Update sandi di tabel utama
        mysqli_query($koneksi, "UPDATE $tabel SET password='$pass_baru' WHERE $kolom='$email'");
        
        // Hapus OTP (Hangus setelah dipakai)
        mysqli_query($koneksi, "DELETE FROM password_resets WHERE email='$email'");
        
        // Bersihkan sesi
        unset($_SESSION['email_reset']);

        echo "<script>
                alert('BERHASIL! Kata sandi Anda telah diubah. Silakan Login dengan sandi baru.');
                window.location.href='login.php';
              </script>";
    } else {
        // JIKA OTP SALAH
        echo "<script>alert('GAGAL! Kode OTP salah. Silakan periksa kembali.'); window.history.back();</script>";
    }
}
?>