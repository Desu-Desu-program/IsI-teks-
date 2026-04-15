<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, strtolower($_POST['email']));
    $domain = end(explode('@', $email));

    // Tentukan tabel untuk mengecek apakah email ada
    $tabel = ""; $kolom = "";
    if ($domain === 'gmail.com') { $tabel = "pasien"; $kolom = "email_pasien"; }
    else if ($domain === 'adminnc.com') { $tabel = "admin"; $kolom = "email_admin"; }
    else if ($domain === 'ahligizincc.com') { $tabel = "ahli_gizi"; $kolom = "email_ahli_gizi"; }
    else {
        echo "<script>alert('Domain tidak valid!'); window.history.back();</script>"; exit();
    }

    // Cek apakah email terdaftar
    $cek = mysqli_query($koneksi, "SELECT * FROM $tabel WHERE $kolom='$email'");
    if (mysqli_num_rows($cek) > 0) {
        // 1. BUAT KODE OTP 6 DIGIT ACAK
        $otp = rand(100000, 999999);
        
        // 2. SIMPAN KE DATABASE SEMENTARA
        // Hapus OTP lama jika pernah minta sebelumnya agar tidak menumpuk
        mysqli_query($koneksi, "DELETE FROM password_resets WHERE email='$email'");
        mysqli_query($koneksi, "INSERT INTO password_resets (email, otp) VALUES ('$email', '$otp')");

        // Simpan email di session agar form selanjutnya tahu siapa yang sedang reset
        $_SESSION['email_reset'] = $email;

        // 3. SIMULASI KIRIM EMAIL (Di realita ini pakai PHPMailer, di localhost kita pakai Alert)
        $pesan_email = "SIMULASI KOTAK MASUK EMAIL:\\n\\nKode OTP Anda adalah: " . $otp . "\\n\\nJangan berikan kode ini kepada siapapun!";
        
        echo "<script>
                alert('$pesan_email');
                window.location.href='input_otp.php';
              </script>";
    } else {
        echo "<script>alert('Email belum terdaftar!'); window.history.back();</script>";
    }
}
?>