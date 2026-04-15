<?php 
include 'koneksi.php';

// Ambil data dari form (Pastikan nama input di HTML pendaftaran.php sesuai)
$nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']); 
$email        = mysqli_real_escape_string($koneksi, strtolower($_POST['email']));
$no_telp      = mysqli_real_escape_string($koneksi, $_POST['no_telp']); // BARU
$alamat       = mysqli_real_escape_string($koneksi, $_POST['alamat']);  // BARU
$password     = mysqli_real_escape_string($koneksi, $_POST['password']);
$konfirmasi   = mysqli_real_escape_string($koneksi, $_POST['konfirmasi_password']);

// 1. Validasi Kosong (Ditambah WA dan Alamat)
if (empty($nama_lengkap) || empty($email) || empty($no_telp) || empty($alamat) || empty($password)) {
    echo "<script>alert('GAGAL! Semua kolom (Nama, Email, WA, Alamat, Sandi) wajib diisi!'); window.history.back();</script>";
    exit();
}

// 2. Validasi Domain Gmail
$pecah_email = explode('@', $email);
$domain = end($pecah_email);
if ($domain !== 'gmail.com') {
    echo "<script>alert('GAGAL! Pasien wajib mendaftar menggunakan email @gmail.com'); window.history.back();</script>";
    exit();
}

// 3. Validasi Sandi (Minimal 8 karakter)
if (strlen($password) < 8) {
    echo "<script>alert('GAGAL! Kata sandi minimal 8 karakter.'); window.history.back();</script>";
    exit();
}
if ($password !== $konfirmasi) {
    echo "<script>alert('GAGAL! Konfirmasi sandi tidak cocok.'); window.history.back();</script>";
    exit();
}

// 4. Cek Email Ganda
$cek_email = mysqli_query($koneksi, "SELECT * FROM pasien WHERE email_pasien='$email'");
if (mysqli_num_rows($cek_email) > 0) {
    echo "<script>alert('Email sudah terdaftar!'); window.history.back();</script>";
    exit();
}

// 5. Eksekusi Simpan ke Tabel Pasien (Kolom disesuaikan dengan Kelola Pasien)
$username_otomatis = $pecah_email[0];
$query = "INSERT INTO pasien (nama_lengkap, username, email_pasien, no_telp, alamat, password) 
          VALUES ('$nama_lengkap', '$username_otomatis', '$email', '$no_telp', '$alamat', '$password')";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Pendaftaran Berhasil! Halo $nama_lengkap, silakan login.'); window.location.href = 'login.php';</script>";
} else {
    echo "<script>alert('Error Sistem: " . addslashes(mysqli_error($koneksi)) . "'); window.history.back();</script>";
}
?>