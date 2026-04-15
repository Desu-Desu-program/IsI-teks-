<?php 
// 1. INISIALISASI SESI & CEK LOGIN
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tendang kembali ke login jika bukan pasien
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "pasien") {
    header("Location: ../login.php");
    exit();
}

include '../koneksi.php'; 

$id_user = $_SESSION['id_pasien'];
$nama_user = $_SESSION['nama'];

// 2. AMBIL DATA PROFIL FISIK PASIEN
$user = null;
$bmi = 0;
$kategori_bmi = "-";
$bg_bmi = "bg-secondary";
$tdee = 0;

$query_profil = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien = '$id_user'");
if($query_profil && mysqli_num_rows($query_profil) > 0) {
    $user = mysqli_fetch_assoc($query_profil);
    
    // Hitung BMI & Kalori Dasar (Jika data sudah diisi)
    if(!empty($user['berat_badan']) && !empty($user['tinggi_badan'])) {
        $bb = (float)$user['berat_badan'];
        $tb = (float)$user['tinggi_badan'] / 100;
        $bmi = $bb / ($tb * $tb);
        
        if ($bmi < 18.5) { $kategori_bmi = "Kurus"; $bg_bmi = "bg-warning text-dark"; } 
        else if ($bmi < 25) { $kategori_bmi = "Normal"; $bg_bmi = "bg-success"; } 
        else if ($bmi < 30) { $kategori_bmi = "Kelebihan Berat Badan"; $bg_bmi = "bg-warning text-dark"; } 
        else { $kategori_bmi = "Obesitas"; $bg_bmi = "bg-danger"; }

        // Simulasi TDEE kasar
        $tdee = ($user['jenis_kelamin'] == 'Laki-laki') ? (10 * $bb) + (6.25 * ($tb*100)) - (5 * 20) + 5 : (10 * $bb) + (6.25 * ($tb*100)) - (5 * 20) - 161;
        $tdee = $tdee * 1.2; 
    }
}

// 3. AMBIL DATA JADWAL RESERVASI
$jadwal = null;
try {
    $query_jadwal = mysqli_query($koneksi, "SELECT * FROM reservasi_2 WHERE id_pasien = '$id_user' ORDER BY id_reservasi DESC LIMIT 1");
    if($query_jadwal && mysqli_num_rows($query_jadwal) > 0) {
        $jadwal = mysqli_fetch_assoc($query_jadwal);
    }
} catch (Exception $e) {}

// 4. DATABASE DUMMY ARTIKEL
$artikel_beranda = [
    ["id" => 1, "kat" => "Edukasi", "judul" => "Virtual Assistant VANESA untuk Edukasi Diabetes Mellitus", "img" => "https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=400", "tgl" => "05 Mar 2026"],
    ["id" => 2, "kat" => "Gizi", "judul" => "Katering Sehat NCC Polije: Solusi Menu Gizi Seimbang", "img" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400", "tgl" => "01 Mar 2026"],
    ["id" => 3, "kat" => "Fakta", "judul" => "5 Mitos Seputar Diet Karbo yang Sering Salah Paham", "img" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400", "tgl" => "26 Feb 2026"],
    ["id" => 4, "kat" => "Gaya Hidup", "judul" => "Pentingnya Hidrasi: Berapa Liter Air yang Anda Butuhkan?", "img" => "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400", "tgl" => "20 Feb 2026"]
];

include '../layouts/header.php'; 
?>

<style>
    :root {
        --ncc-primary: #447f98;          
        --ncc-primary-light: #bad6e3;    
        --ncc-secondary: #324b5c;        
        --ncc-bg-body: #f8fafc;          
    }

    body { background-color: var(--ncc-bg-body); color: #475569; font-family: 'Poppins', sans-serif; overflow-x: hidden; }
    h1, h2, h3, h4, h5, h6 { color: var(--ncc-secondary); font-weight: 800; letter-spacing: -0.5px; }
    a { text-decoration: none; }

    /* HERO SECTION */
    .hero-curved {
        background: linear-gradient(135deg, #e4f1f7 0%, var(--ncc-primary-light) 100%);
        border-bottom-left-radius: 50px; border-bottom-right-radius: 50px;
        padding: 50px 0 120px 0; margin-bottom: -70px; position: relative; z-index: 1;
    }
    .hero-card {
        background: white; border-radius: 24px; padding: 40px 50px;
        box-shadow: 0 15px 35px rgba(68,127,152,0.1); display: flex; align-items: center; justify-content: space-between;
    }
    .hero-icon-right {
        width: 140px; height: 140px; border-radius: 50%; background: var(--ncc-bg-body);
        display: flex; align-items: center; justify-content: center; border: 8px solid white;
        box-shadow: inset 0 10px 20px rgba(0,0,0,0.05), 0 15px 30px rgba(68,127,152,0.15);
    }

    /* MENU SECTION */
    .menu-section { position: relative; z-index: 2; margin-bottom: 50px; }
    .menu-container {
        background: white; border-radius: 24px; padding: 40px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;
    }
    .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; justify-items: center; }
    .menu-item {
        display: flex; flex-direction: column; align-items: center; text-align: center;
        width: 100%; padding: 15px; border-radius: 16px; transition: 0.3s; cursor: pointer; color: var(--ncc-secondary); border: none; background: transparent;
    }
    .menu-item:hover { background: var(--ncc-bg-body); transform: translateY(-5px); color: var(--ncc-primary); }
    .menu-icon {
        width: 70px; height: 70px; border-radius: 50%; border: 2px solid var(--ncc-primary);
        display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--ncc-secondary);
        margin-bottom: 10px; background: white; transition: 0.3s;
    }
    .menu-item:hover .menu-icon { background: var(--ncc-primary); color: white; }
    
    .menu-divider { display: flex; align-items: center; margin: 30px 0; }
    .menu-divider::before, .menu-divider::after { content: ''; flex: 1; border-bottom: 2px dashed #e2e8f0; }
    .menu-badge { background: var(--ncc-bg-body); padding: 8px 20px; border-radius: 50px; font-size: 0.8rem; font-weight: 800; color: var(--ncc-secondary); margin: 0 15px; border: 1px solid #e2e8f0; }

    /* APPOINTMENT CARD */
    .appointment-card { background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; margin-bottom: 40px; overflow: hidden; }
    .card-accent { width: 10px; background-color: #10b981; }
    .card-main { padding: 30px; flex: 1; border-right: 2px dashed #f1f5f9; }
    .card-side { padding: 30px; background: #fcfdfe; display: flex; flex-direction: column; justify-content: center; align-items: center; min-width: 180px; }
    .label-small { font-size: 0.7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
    .val-bold { font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 12px; }
    
    /* GIZI GRID */
    .gizi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 60px; }
    .gizi-card { background: white; border-radius: 16px; padding: 25px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
    .g-card-val { font-size: 2.2rem; font-weight: 800; color: var(--ncc-secondary); line-height: 1; margin: 15px 0 10px; }

    /* EDUKASI KARTU MODERN */
    .edu-card {
        background: white; border-radius: 20px; border: none; overflow: hidden; 
        transition: all 0.3s ease; display: flex; flex-direction: column; height: 100%;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .edu-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(68,127,152,0.1); }
    .edu-img-wrapper { position: relative; height: 180px; overflow: hidden; }
    .edu-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
    .edu-card:hover .edu-img { transform: scale(1.05); }
    .edu-badge { position: absolute; top: 15px; left: 15px; background: rgba(255,255,255,0.9); color: var(--ncc-primary); font-weight: 700; padding: 5px 12px; border-radius: 30px; font-size: 0.75rem; backdrop-filter: blur(5px); }

    /* PROFESIONAL KARTU MODERN */
    .expert-card {
        background: white; border-radius: 24px; padding: 40px 20px 30px; text-align: center;
        border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: all 0.3s ease; height: 100%;
        position: relative; margin-top: 50px;
    }
    .expert-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(68,127,152,0.1); border-bottom: 5px solid var(--ncc-primary); }
    .expert-photo-wrapper {
        width: 130px; height: 130px; border-radius: 50%; margin: -100px auto 20px;
        background: white; padding: 6px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .expert-photo { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }

    @media (max-width: 991px) {
        .hero-card { flex-direction: column; text-align: center; padding: 30px; }
        .hero-icon-right { display: none; }
        .gizi-grid { grid-template-columns: 1fr; }
        .appointment-card { flex-direction: column; }
        .card-main { border-right: none; border-bottom: 2px dashed #f1f5f9; }
    }
</style>

<section class="hero-curved">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero-card">
                    <div>
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ncc-primary); font-size: 0.8rem;">
                            <i class="bi bi-shield-check me-1"></i> DASHBOARD PASIEN
                        </span>
                        <h1 style="font-size: 2.5rem; line-height: 1.2; margin-bottom: 5px;">Selamat Datang,</h1>
                        <h3 style="color: var(--ncc-primary); font-size: 1.8rem; margin-bottom: 25px;"><?= htmlspecialchars($nama_user); ?></h3>
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-person-check text-success me-2"></i>Pasien Terdaftar</span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-shield-lock text-primary me-2"></i>Akses Penuh</span>
                        </div>
                    </div>
                    <div class="hero-icon-right">
                        <i class="bi bi-person-heart" style="font-size: 4.5rem; color: #ef4444;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="menu-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="menu-container">
                    <div class="menu-grid">
                        <a href="../pages_pasien/kalkulator_publik.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-calculator"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Cek Kalori</span>
                        </a>
                        <a href="../pages_pasien/bb_ideal.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-person-check"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">BB Ideal</span>
                        </a>
                        <a href="../pages_pasien/artikel.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-journal-text"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Edukasi</span>
                        </a>
                    </div>
                    
                    <div class="menu-divider"><span class="menu-badge">FITUR KHUSUS PASIEN</span></div>
                    
                    <div class="menu-grid">
                        <a href="inbox_konsultasi.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-envelope-paper"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Inbox Hasil</span>
                        </a>
                        <a href="chat_room.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-chat-dots"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Tanya Ahli</span>
                        </a>
                        <a href="reservasi.php" class="menu-item">
                            <div class="menu-icon"><i class="bi bi-calendar-plus"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Reservasi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    
    <?php if($jadwal): ?>
        
        <?php if(strtolower($jadwal['status']) == 'acc'): ?>
            <div class="appointment-card">
                <div class="card-accent"></div>
                <div class="card-main">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark m-0">Kartu Kunjungan Konsultasi</h5>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small fw-bold"><i class="bi bi-check-circle-fill me-1"></i> TERKONFIRMASI</span>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <p class="label-small mb-1">Nama Pasien</p>
                            <p class="val-bold"><?= strtoupper($nama_user) ?></p>
                            <p class="label-small mb-1">Poliklinik</p>
                            <p class="val-bold">Gizi Klinik NCC Polije</p>
                        </div>
                        <div class="col-6">
                            <p class="label-small mb-1">Tanggal Kedatangan</p>
                            <p class="val-bold"><?= date('l, d M Y', strtotime($jadwal['tanggal_reservasi'])) ?></p>
                            <p class="label-small mb-1">Sesi Waktu</p>
                            <p class="val-bold text-primary"><?= htmlspecialchars($jadwal['waktu_reservasi']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="card-side text-center">
                    <p class="label-small mb-1">ID Reservasi</p>
                    <h3 class="fw-bold text-dark mb-0">#<?= $jadwal['id_reservasi'] ?></h3>
                    <hr class="w-100 my-3 opacity-25">
                    <p class="text-muted small mb-0" style="line-height: 1.4;">Harap datang 10 menit lebih awal.</p>
                </div>
            </div>

        <?php elseif(strtolower($jadwal['status']) == 'ditolak'): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-5" style="border-left: 5px solid #ef4444 !important;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-danger bg-opacity-10 p-2 rounded-circle">
                            <i class="bi bi-x-circle text-danger fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0">Reservasi Tidak Dapat Disetujui</h5>
                    </div>
                    <p class="text-muted small mb-3">Mohon maaf, pengajuan jadwal Anda pada <strong><?= date('d M Y', strtotime($jadwal['tanggal_reservasi'])) ?></strong> telah ditolak dengan alasan:</p>
                    <div class="p-3 bg-light rounded-3 border-start border-danger border-4 mb-3">
                        <p class="mb-0 fw-bold text-secondary italic">"<?= !empty($jadwal['alasan_tolak']) ? htmlspecialchars($jadwal['alasan_tolak']) : 'Jadwal penuh atau kendala teknis dari Admin.' ?>"</p>
                    </div>
                    <a href="reservasi.php" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold shadow-sm">Pilih Jadwal Lain</a>
                </div>
            </div>

        <?php elseif(strtolower($jadwal['status']) == 'menunggu validasi'): ?>
            <div class="p-4 bg-white border rounded-4 shadow-sm mb-5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-clock-history text-warning fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1">Reservasi Sedang Diverifikasi</h6>
                        <p class="text-muted small mb-0">Admin sedang memvalidasi jadwal Anda. Silakan cek kembali beberapa saat lagi.</p>
                    </div>
                </div>
                <span class="badge bg-light text-warning border px-3 py-2 rounded-pill small">Pending Validasi</span>
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-end mb-3 mt-4">
        <div>
            <h3 style="font-size: 1.5rem; margin: 0;"><i class="bi bi-file-earmark-medical text-primary me-2"></i>Status Gizi & Kebutuhan Harian</h3>
            <p class="text-muted small mb-0 mt-1">Berdasarkan data profil fisik terakhir yang Anda simpan.</p>
        </div>
        <a href="profil.php" class="btn btn-outline-secondary btn-sm rounded-pill fw-bold px-3 d-none d-md-block"><i class="bi bi-pencil-square me-1"></i> Update Data</a>
    </div>

    <div class="gizi-grid">
        <div class="gizi-card">
            <h6 class="fw-bold text-dark"><i class="bi bi-activity text-secondary me-2"></i> Indeks Massa Tubuh</h6>
            <div class="g-card-val"><?= ($bmi > 0) ? number_format($bmi, 1) : '0.0' ?> <span style="font-size: 0.9rem; color: #94a3b8;">Skor BMI</span></div>
            <span class="badge <?= $bg_bmi ?> rounded-pill mb-3 px-3 py-2"><?= $kategori_bmi ?></span>
            <p class="small text-muted mb-0">Rasio standar medis antara berat dan tinggi badan Anda.</p>
        </div>

        <div class="gizi-card">
            <h6 class="fw-bold text-dark"><i class="bi bi-rulers text-secondary me-2"></i> Berat & Tinggi Badan</h6>
            <div class="g-card-val mb-2"><?= !empty($user['berat_badan']) ? htmlspecialchars($user['berat_badan']) : '0' ?> <span style="font-size: 1rem;">kg</span></div>
            <div class="fw-bold text-dark mb-3">Tinggi: <?= !empty($user['tinggi_badan']) ? htmlspecialchars($user['tinggi_badan']) : '0' ?> cm</div>
            <p class="small text-muted mb-0">Data fisik dasar untuk perhitungan nutrisi.</p>
        </div>

        <div class="gizi-card">
            <h6 class="fw-bold text-danger"><i class="bi bi-lightning-charge-fill me-2"></i> Target Kalori Harian</h6>
            <div class="g-card-val" style="margin-top: 15px; margin-bottom: 15px;"><?= ($tdee > 0) ? number_format($tdee, 0, ',', '.') : '0' ?> <span style="font-size: 1rem; color: #94a3b8;">Kkal / hari</span></div>
            <p class="small text-muted mb-0">Estimasi energi harian untuk fungsi tubuh optimal (TDEE).</p>
        </div>
    </div>
    <div class="text-center mb-5 d-md-none">
        <a href="profil.php" class="btn btn-outline-secondary rounded-pill fw-bold px-4 w-100"><i class="bi bi-pencil-square me-1"></i> Update Data Fisik</a>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4 mt-5">
        <h3 style="font-size: 1.5rem; margin: 0;">Berita & Edukasi Terkini</h3>
        <a href="../pages_pasien/artikel.php" class="text-primary fw-bold small text-decoration-none">Lihat Semua</a>
    </div>
    
    <div class="row g-4 mb-5">
        <?php foreach($artikel_beranda as $art): ?>
        <div class="col-md-6 col-lg-3">
            <a href="detail_artikel.php?id=<?= $art['id'] ?>" class="text-decoration-none">
                <div class="edu-card">
                    <div class="edu-img-wrapper">
                        <span class="edu-badge"><?= $art['kat'] ?></span>
                        <img src="<?= $art['img'] ?>" alt="Thumbnail" class="edu-img">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-dark mb-3" style="line-height: 1.5; font-size: 1rem;"><?= $art['judul'] ?></h6>
                        <div class="mt-auto d-flex align-items-center text-muted small border-top pt-3">
                            <i class="bi bi-calendar3 me-2 text-primary"></i> <?= $art['tgl'] ?>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <h3 style="font-size: 1.5rem; margin-bottom: 40px; margin-top: 50px;" class="text-center">Dietisien Pendamping Anda</h3>
    <div class="row justify-content-center g-4 mb-5">
        <div class="col-md-6 col-lg-4">
            <div class="expert-card">
                <div class="expert-photo-wrapper">
                    <img src="../assets/img/2.jpg" alt="Ahli Gizi" class="expert-photo" onerror="this.src='https://ui-avatars.com/api/?name=Rizal+Permadi&background=bad6e3&color=324b5c&size=150'">
                </div>
                <span class="badge bg-warning text-dark mb-3 rounded-pill px-3 py-2">Kepala Dietisien NCC</span>
                <h5 class="fw-bold mb-1 text-dark">M Rizal Permadi, S.Gz.</h5>
                <p class="text-muted small mb-3">Spesialis Gizi Penyakit Dalam & Obesitas</p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <div class="bg-light p-2 rounded-circle text-primary"><i class="bi bi-award-fill"></i></div>
                    <div class="bg-light p-2 rounded-circle text-primary"><i class="bi bi-clipboard2-pulse-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-5 text-center text-white rounded-4 shadow-lg mb-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--ncc-primary) 0%, var(--ncc-secondary) 100%);">
        <i class="bi bi-clipboard2-data position-absolute" style="font-size: 12rem; color: white; opacity: 0.05; left: -2%; top: -10%;"></i>
        <div class="position-relative z-index-1">
            <h2 class="text-white mb-3 fw-bold">Pantau Terus Progres Anda!</h2>
            <p class="mb-4 mx-auto" style="opacity: 0.9; max-width: 600px;">Update data fisik Anda secara berkala agar sistem dapat menghitung kebutuhan gizi Anda dengan tingkat akurasi yang lebih tinggi.</p>
            <a href="profil.php" class="btn btn-light text-primary fw-bold rounded-pill px-5 py-3 shadow-sm"><i class="bi bi-person-lines-fill me-2"></i>Update Profil Gizi</a>
        </div>
    </div>

</div>

<?php include '../layouts/footer.php'; ?>