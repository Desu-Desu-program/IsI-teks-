<?php
/**
 * ==========================================================================================
 * PROJECT      : TEFA NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : dashboard.php (AHLI GIZI)
 * DESKRIPSI    : Ringkasan aktivitas dengan statistik antrean harian & total.
 * ==========================================================================================
 */

include '../layouts/header_gizi.php'; 

date_default_timezone_set('Asia/Jakarta');
$jam = date('H');
if ($jam < 12) $sapaan = "Selamat Pagi";
elseif ($jam < 15) $sapaan = "Selamat Siang";
elseif ($jam < 18) $sapaan = "Selamat Sore";
else $sapaan = "Selamat Malam";

// 1. Ambil Statistik Real-time
// A. Hitung Pasien yang dijadwalkan KHUSUS HARI INI (Status ACC)
$tgl_hari_ini = date('Y-m-d');
$q_hari_ini = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM reservasi_2 WHERE tanggal_reservasi = '$tgl_hari_ini' AND status = 'ACC'");
$jml_hari_ini = mysqli_fetch_assoc($q_hari_ini)['total'];

// B. Hitung TOTAL SELURUH ANTREAN (Semua yang sudah di-ACC Admin)
$q_total_antrean = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM reservasi_2 WHERE status = 'ACC'");
$jml_total_antrean = mysqli_fetch_assoc($q_total_antrean)['total'];

// C. Hitung Total Konsultasi yang sudah diselesaikan (Data di tabel hasil)
$q_selesai = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM hasil WHERE id_ahli_gizi = '$id_gizi'");
$jml_selesai = mysqli_fetch_assoc($q_selesai)['total'];

// 2. Ambil 3 Pasien Terdekat untuk ditampilkan di tabel preview
$q_terbaru = mysqli_query($koneksi, "
    SELECT r.*, p.nama_lengkap 
    FROM reservasi_2 r 
    JOIN pasien p ON r.id_pasien = p.id_pasien 
    WHERE r.status = 'ACC' 
    ORDER BY r.tanggal_reservasi ASC, r.waktu_reservasi ASC 
    LIMIT 3
");
?>

<div class="container-fluid p-0">
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="p-4 bg-white rounded-4 shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><?= $sapaan; ?>, Dietisien <?= explode(' ', $nama_gizi)[0]; ?>!</h4>
                    <p class="text-muted mb-0 small">Sistem siap melayani. Pantau antrean Anda di bawah ini.</p>
                </div>
                <div class="d-none d-md-block text-end">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                        <i class="bi bi-clock-history me-2"></i>Sesi Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Pasien Hari Ini</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $jml_hari_ini; ?></h2>
                    </div>
                    <div class="p-3 bg-info bg-opacity-10 rounded-4">
                        <i class="bi bi-calendar2-day text-info fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">Jadwal tanggal <?= date('d M'); ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Total Antrean</p>
                        <h2 class="fw-bold mb-0 text-primary"><?= $jml_total_antrean; ?></h2>
                    </div>
                    <div class="p-3 bg-primary bg-opacity-10 rounded-4">
                        <i class="bi bi-list-task text-primary fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="jadwal_konsultasi.php" class="text-primary text-decoration-none small fw-bold">
                        Kelola semua jadwal <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-muted small fw-bold text-uppercase mb-1">Selesai Melayani</p>
                        <h2 class="fw-bold mb-0 text-success"><?= $jml_selesai; ?></h2>
                    </div>
                    <div class="p-3 bg-success bg-opacity-10 rounded-4">
                        <i class="bi bi-check2-all text-success fs-3"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">Laporan terkirim ke Admin</span>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold text-dark mb-0">Pasien Terdekat Selanjutnya</h6>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 border-0 small fw-bold text-muted">NAMA PASIEN</th>
                                <th class="py-3 border-0 small fw-bold text-muted text-center">JADWAL</th>
                                <th class="py-3 border-0 small fw-bold text-muted text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($q_terbaru) == 0) : ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">Tidak ada antrean tersisa.</td>
                                </tr>
                            <?php else : ?>
                                <?php while ($row = mysqli_fetch_assoc($q_terbaru)) : ?>
                                <tr>
                                    <td><div class="fw-bold text-dark small"><?= htmlspecialchars($row['nama_lengkap']); ?></div></td>
                                    <td class="text-center">
                                        <div class="small text-muted"><?= date('d M Y', strtotime($row['tanggal_reservasi'])); ?></div>
                                        <div class="badge bg-light text-primary border-0 rounded-pill" style="font-size: 0.7rem;">Sesi: <?= $row['waktu_reservasi']; ?></div>
                                    </td>
                                    <td class="text-center">
                                        <a href="jadwal_konsultasi.php" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">Mulai Sesi</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Alur Layanan NCC</h6>
                <ul class="list-unstyled small mb-0" style="opacity: 0.9;">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1"></i> 
                        <div>Admin memvalidasi data dan mengatur jadwal.</div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1"></i> 
                        <div>Ahli Gizi memberikan catatan kondisi dan rekomendasi menu.</div>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-check-circle-fill me-2 mt-1"></i> 
                        <div>Admin mengirim hasil tersebut agar dapat dilihat pasien di menu Inbox.</div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

<?php include '../layouts/footer_gizi.php'; ?>