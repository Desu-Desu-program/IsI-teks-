<?php
/**
 * ==========================================================================================
 * FILE         : profil.php (KHUSUS PASIEN)
 * DESKRIPSI    : Update riwayat reservasi dengan fitur Pop-up Alasan Penolakan.
 * ==========================================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tendang jika belum login
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "pasien") {
    header("Location: ../login.php");
    exit();
}

include '../koneksi.php';

$id_user = $_SESSION['id_pasien'];
$pesan_sukses = "";
$pesan_error = "";

// 1. PROSES UPDATE DATA FISIK
if (isset($_POST['btn_simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pasien']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $bb = (float)$_POST['berat_badan'];
    $tb = (float)$_POST['tinggi_badan'];

    $bmi = 0;
    if ($bb > 0 && $tb > 0) {
        $tb_meter = $tb / 100;
        $bmi = $bb / ($tb_meter * $tb_meter);
    }

    try {
        $update = mysqli_query($koneksi, "UPDATE pasien SET 
            nama_lengkap = '$nama', email_pasien = '$email', 
            no_telp = '$no_hp', berat_badan = '$bb', 
            tinggi_badan = '$tb', bmi = '$bmi'
            WHERE id_pasien = '$id_user'");
            
        if ($update) {
            $_SESSION['nama'] = $nama;
            $pesan_sukses = "Data fisik dan profil Anda berhasil diperbarui!";
        } else {
            $pesan_error = "Gagal memperbarui data. Silakan coba lagi.";
        }
    } catch (Exception $e) {
        $pesan_error = "Terjadi kesalahan sistem: " . $e->getMessage();
    }
}

// 2. AMBIL DATA PROFIL SAAT INI
$user = null;
try {
    $query = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien = '$id_user'");
    if ($query && mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        $user['nama_pasien'] = $user['nama_lengkap'] ?? '';
        $user['email'] = $user['email_pasien'] ?? '';
        $user['no_hp'] = $user['no_telp'] ?? '';
    }
} catch (Exception $e) {
    die("Gagal memuat data pengguna.");
}

// 3. AMBIL RIWAYAT RESERVASI
$riwayat_reservasi = [];
$error_kolom_reservasi = false;

try {
    $q_riwayat = mysqli_query($koneksi, "SELECT * FROM reservasi_2 WHERE id_pasien = '$id_user' ORDER BY id_reservasi DESC LIMIT 5");
    if ($q_riwayat) {
        while ($row = mysqli_fetch_assoc($q_riwayat)) {
            $row['sesi'] = $row['waktu_reservasi'] ?? '-';
            $riwayat_reservasi[] = $row;
        }
    }
} catch (Exception $e) {
    $error_kolom_reservasi = true; 
}

include '../layouts/header.php';
?>

<style>
    :root {
        --ncc-primary: #447f98;          
        --ncc-secondary: #324b5c;        
        --ncc-bg-body: #f8fafc;          
        --ncc-border: #e2e8f0;           
    }
    body { background-color: var(--ncc-bg-body); font-family: 'Poppins', sans-serif; color: #475569; }
    h1, h2, h3, h4, h5, h6 { color: var(--ncc-secondary); font-weight: 800; }
    
    .profil-header {
        background: linear-gradient(135deg, var(--ncc-secondary) 0%, var(--ncc-primary) 100%);
        padding: 60px 0 80px;
        border-bottom-left-radius: 40px;
        border-bottom-right-radius: 40px;
        color: white;
        margin-bottom: -50px;
    }
    
    .profil-card {
        background: white; border-radius: 24px; padding: 40px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.05); border: 1px solid var(--ncc-border);
        margin-bottom: 30px;
    }
    
    .avatar-circle {
        width: 100px; height: 100px; border-radius: 50%;
        background: #e4f1f7; color: var(--ncc-primary); display: flex;
        align-items: center; justify-content: center; font-size: 3rem;
        border: 4px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-top: -80px; margin-bottom: 20px;
    }

    .form-label { font-weight: 600; color: var(--ncc-secondary); font-size: 0.9rem; }
    .form-control { border-radius: 12px; padding: 12px 15px; border-color: var(--ncc-border); background-color: #f8fafc; }
    
    .btn-simpan {
        background-color: var(--ncc-primary); color: white; border-radius: 50px;
        padding: 12px 30px; font-weight: 700; transition: 0.3s; border: none;
    }
    .btn-simpan:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(68, 127, 152, 0.2); }
    
    .riwayat-item {
        padding: 20px; border: 1px solid var(--ncc-border); border-radius: 16px;
        margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center;
        transition: 0.3s;
    }

    /* Kursor tangan hanya jika statusnya Ditolak (agar user tahu bisa diklik) */
    .badge-tolak { cursor: help; }
</style>

<div class="profil-header">
    <div class="container text-center">
        <h2 class="text-white mb-2">Pengaturan Profil & Fisik</h2>
        <p class="mb-0 opacity-75">Data Anda digunakan untuk kebutuhan administrasi dan rekam medis.</p>
    </div>
</div>

<div class="container">
    <div class="row">
        
        <!-- KOLOM FORM PROFIL -->
        <div class="col-lg-7">
            <div class="profil-card">
                <div class="avatar-circle mx-auto"><i class="bi bi-person-fill"></i></div>
                <h4 class="text-center mb-4"><?= htmlspecialchars($user['nama_pasien']) ?></h4>
                
                <?php if($pesan_sukses): ?>
                    <div class="alert alert-success rounded-4 border-0 mb-4"><i class="bi bi-check-circle-fill me-2"></i> <?= $pesan_sukses ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <h6 class="fw-bold mb-3 mt-4 text-primary border-bottom pb-2">Informasi Akun</h6>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_pasien" class="form-control" value="<?= htmlspecialchars($user['nama_pasien']) ?>" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="form-label">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 mt-5 text-primary border-bottom pb-2">Data Fisik Klinis</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Berat Badan Terkini</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="berat_badan" class="form-control" value="<?= htmlspecialchars($user['berat_badan'] ?? '0') ?>">
                                <span class="input-group-text">Kg</span>
                            </div>
                        </div>
                        <div class="col-md-6 mt-3 mt-md-0">
                            <label class="form-label">Tinggi Badan</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_badan" class="form-control" value="<?= htmlspecialchars($user['tinggi_badan'] ?? '0') ?>">
                                <span class="input-group-text">Cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" name="btn_simpan" class="btn-simpan"><i class="bi bi-save me-2"></i>Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KOLOM RIWAYAT RESERVASI -->
        <div class="col-lg-5">
            <div class="profil-card p-4 mb-3">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h5 class="fw-bold mb-0">Riwayat Reservasi</h5>
                    <a href="reservasi.php" class="small text-decoration-none fw-bold">Buat Baru</a>
                </div>
                
                <?php if($error_kolom_reservasi || empty($riwayat_reservasi)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x fs-1 opacity-50 mb-2"></i>
                        <p class="small mb-0">Belum ada riwayat pengajuan.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($riwayat_reservasi as $row): 
                        $status = strtolower($row['status']);
                        // Logika Warna Badge
                        if($status == 'acc') {
                            $badge_class = 'bg-success';
                            $modal_trigger = '';
                        } elseif ($status == 'ditolak') {
                            $badge_class = 'bg-danger badge-tolak';
                            $modal_trigger = 'data-bs-toggle="modal" data-bs-target="#modalTolak'.$row['id_reservasi'].'"';
                        } else {
                            $badge_class = 'bg-warning text-dark';
                            $modal_trigger = '';
                        }
                    ?>
                        <div class="riwayat-item">
                            <div>
                                <h6 class="fw-bold text-dark mb-1"><?= date('d M Y', strtotime($row['tanggal_reservasi'])) ?></h6>
                                <small class="text-muted">Jam: <?= htmlspecialchars($row['sesi']) ?></small>
                            </div>
                            <!-- Badge Status -->
                            <span class="badge <?= $badge_class ?> rounded-pill px-3 py-2" <?= $modal_trigger ?>>
                                <?= htmlspecialchars($row['status']) ?>
                                <?php if($status == 'ditolak'): ?> <i class="bi bi-info-circle ms-1"></i> <?php endif; ?>
                            </span>
                        </div>

                        <!-- POP UP (MODAL) ALASAN PENOLAKAN -->
                        <?php if($status == 'ditolak'): ?>
                        <div class="modal fade" id="modalTolak<?= $row['id_reservasi'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 rounded-4 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="fw-bold text-danger mb-0">Informasi Penolakan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <p class="text-muted small mb-2">Admin memberikan keterangan berikut untuk reservasi tanggal <?= date('d M Y', strtotime($row['tanggal_reservasi'])) ?>:</p>
                                        <div class="p-3 bg-danger bg-opacity-10 border-start border-danger border-4 rounded-3">
                                            <p class="mb-0 fw-bold text-dark italic">"<?= !empty($row['alasan_tolak']) ? htmlspecialchars($row['alasan_tolak']) : 'Tidak ada alasan spesifik.' ?>"</p>
                                        </div>
                                        <p class="small text-muted mt-3 mb-0 text-center">Silakan hubungi Admin atau buat reservasi baru di hari lain.</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <a href="beranda.php" class="btn btn-outline-secondary w-100 rounded-pill fw-bold py-3 shadow-sm" style="background: white;">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

<?php include '../layouts/footer.php'; ?>