<?php 
// 1. INISIALISASI SESI
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../koneksi.php'; 

// 2. DATABASE DUMMY ARTIKEL
$artikel_beranda = [
    [
        "id" => 1, "kat" => "Edukasi Medis", "tgl" => "05 Mar 2026",
        "img" => "https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=400", 
        "judul" => "Virtual Assistant VANESA untuk Edukasi Diabetes Mellitus"
    ],
    [
        "id" => 2, "kat" => "Inovasi Gizi", "tgl" => "01 Mar 2026",
        "img" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400", 
        "judul" => "Katering Sehat NCC Polije: Solusi Menu Gizi Seimbang"
    ],
    [
        "id" => 3, "kat" => "Mitos & Fakta", "tgl" => "26 Feb 2026",
        "img" => "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400", 
        "judul" => "5 Mitos Seputar Diet Karbo yang Sering Salah Paham"
    ],
    [
        "id" => 4, "kat" => "Gaya Hidup", "tgl" => "20 Feb 2026",
        "img" => "https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400", 
        "judul" => "Pentingnya Hidrasi: Berapa Liter Air yang Anda Butuhkan?"
    ]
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

    /* 1. HERO SECTION */
    .hero-curved {
        background: linear-gradient(135deg, #e4f1f7 0%, var(--ncc-primary-light) 100%);
        border-bottom-left-radius: 50px;
        border-bottom-right-radius: 50px;
        padding: 50px 0 120px 0;
        margin-bottom: -70px;
        position: relative;
        z-index: 1;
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

    /* 2. MENU 3x3 SECTION */
    .menu-section { position: relative; z-index: 2; margin-bottom: 80px; }
    .menu-container {
        background: white; border-radius: 24px; padding: 40px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;
    }
    .menu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; justify-items: center; }
    .menu-item {
        display: flex; flex-direction: column; align-items: center; text-align: center;
        width: 100%; padding: 15px; border-radius: 16px; transition: 0.3s; cursor: pointer;
        background: transparent; border: none;
    }
    .menu-item:hover { background: var(--ncc-bg-body); transform: translateY(-5px); }
    .menu-icon {
        width: 70px; height: 70px; border-radius: 50%; border: 2px solid var(--ncc-primary);
        display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: var(--ncc-secondary);
        margin-bottom: 10px; background: white; transition: 0.3s; position: relative;
    }
    .menu-item:hover .menu-icon { background: var(--ncc-primary); color: white; }
    
    .menu-divider { display: flex; align-items: center; margin: 30px 0; }
    .menu-divider::before, .menu-divider::after { content: ''; flex: 1; border-bottom: 2px dashed #e2e8f0; }
    .menu-badge { background: var(--ncc-bg-body); padding: 8px 20px; border-radius: 50px; font-size: 0.8rem; font-weight: 800; color: var(--ncc-secondary); margin: 0 15px; border: 1px solid #e2e8f0; }

    /* 3. ARTIKEL & EDUKASI GRID (Diperbarui) */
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

    /* 4. PROFESIONAL KAMI (Diperbarui) */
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
    }
    @media (max-width: 767px) {
        .menu-icon { width: 60px; height: 60px; font-size: 1.5rem; }
        .menu-grid { gap: 10px; }
    }
</style>

<section class="hero-curved">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="hero-card">
                    <div>
                        <span class="badge rounded-pill mb-3 px-3 py-2" style="background: var(--ncc-primary); font-size: 0.8rem;">
                            <i class="bi bi-shield-check me-1"></i> LAYANAN GIZI TERPADU
                        </span>
                        <h1 style="font-size: 2.8rem; line-height: 1.1; margin-bottom: 5px;">Nutrition Care Center</h1>
                        <h3 style="color: var(--ncc-primary); font-size: 1.4rem; margin-bottom: 25px;">Politeknik Negeri Jember</h3>
                        
                        <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-chat-heart text-primary me-2"></i>Konsultasi Gizi</span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-people text-primary me-2"></i>Konseling Diet</span>
                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><i class="bi bi-clipboard2-pulse text-primary me-2"></i>Manajemen Nutrisi</span>
                        </div>
                    </div>
                    <div class="hero-icon-right">
                        <i class="bi bi-heart-pulse" style="font-size: 5rem; color: #ef4444; background: -webkit-linear-gradient(#ef4444, #b91c1c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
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
                        <a href="kalkulator_publik.php" class="menu-item text-dark">
                            <div class="menu-icon"><i class="bi bi-calculator"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Cek Kalori</span>
                        </a>
                        <a href="bb_ideal.php" class="menu-item text-dark">
                            <div class="menu-icon"><i class="bi bi-person-check"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">BB Ideal</span>
                        </a>
                        <a href="artikel.php" class="menu-item text-dark">
                            <div class="menu-icon"><i class="bi bi-journal-text"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Edukasi</span>
                        </a>
                    </div>

                    <div class="menu-divider">
                        <span class="menu-badge">FITUR KHUSUS PASIEN</span>
                    </div>

                    <div class="menu-grid">
                        <button type="button" class="menu-item text-dark" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <div class="menu-icon"><i class="bi bi-envelope-paper"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Inbox</span>
                        </button>
                        <button type="button" class="menu-item text-dark" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <div class="menu-icon"><i class="bi bi-chat-dots"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Tanya Ahli</span>
                        </button>
                        <button type="button" class="menu-item text-dark" data-bs-toggle="modal" data-bs-target="#modalLogin">
                            <div class="menu-icon"><i class="bi bi-calendar-plus"></i></div>
                            <span class="fw-bold" style="font-size: 0.9rem;">Reservasi</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <img src="../assets/img/1.jpg" alt="NCC Lab" class="img-fluid rounded-4 shadow-sm" style="border: 1px solid #e2e8f0;">
            </div>
            <div class="col-lg-7">
                <span class="badge bg-light text-primary border rounded-pill px-3 py-2 mb-3">Tentang Klinik Kami</span>
                <h2 class="mb-4">Mengenal Tefa NCC Politeknik Negeri Jember</h2>
                <p class="text-muted" style="text-align: justify; line-height: 1.8;">
                    Nutrition Care Center (NCC) merupakan unit pelayanan unggulan berstandar klinis di bawah program studi Gizi Politeknik Negeri Jember. Kami hadir menyediakan fasilitas edukasi dan konsultasi gizi terpadu yang dapat diakses oleh masyarakat umum guna mewujudkan pola hidup yang lebih sehat.
                </p>
                <div class="row mt-4 g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Konsultasi Diet</h6><p class="small text-muted mb-0">Pendampingan medis spesifik.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Analisis Tubuh BIA</h6><p class="small text-muted mb-0">Deteksi lemak dan otot akurat.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Katering Sehat</h6><p class="small text-muted mb-0">Menu presisi sesuai kalori.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle"><i class="bi bi-check2 text-primary fs-5"></i></div>
                            <div><h6 class="fw-bold mb-1">Cek Lab Cepat</h6><p class="small text-muted mb-0">Gula darah, tensi, kolesterol.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: var(--ncc-bg-body);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="text-primary fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Edukasi Gizi</span>
                <h2 class="mb-0 mt-1">Berita & Informasi Terbaru</h2>
            </div>
            <a href="artikel.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold d-none d-md-block">Lihat Semua Artikel</a>
        </div>
        
        <!-- Mengubah horizontal scroll menjadi Grid Modern -->
        <div class="row g-4">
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
        <div class="text-center mt-4 d-md-none">
            <a href="artikel.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold w-100">Lihat Semua Artikel</a>
        </div>
    </div>
</section>

<section class="py-5 bg-white pb-5 mb-4">
    <div class="container pt-4">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;">Tim Medis</span>
            <h2 class="mt-1">Tenaga Profesional Kami</h2>
            <p class="text-muted mx-auto mt-2" style="max-width: 600px;">Layanan konsultasi dan laboratorium didukung oleh tenaga ahli yang berpengalaman di bidangnya.</p>
        </div>

        <!-- Mengubah desain kartu menjadi profil timbul (overlapping photo) -->
        <div class="row justify-content-center g-4 pt-4">
            <div class="col-md-5 col-lg-4">
                <div class="expert-card">
                    <div class="expert-photo-wrapper">
                        <img src="../assets/img/2.jpg" alt="Ahli Gizi" class="expert-photo" onerror="this.src='https://ui-avatars.com/api/?name=Rizal+Permadi&background=bad6e3&color=324b5c&size=150'">
                    </div>
                    <span class="badge bg-warning text-dark mb-3 rounded-pill px-3 py-2">Kepala Dietisien</span>
                    <h5 class="fw-bold mb-1 text-dark">M Rizal Permadi, S.Gz.</h5>
                    <p class="text-muted small mb-3">Spesialis Penyakit Dalam & Manajemen Obesitas</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <div class="bg-light p-2 rounded-circle text-primary"><i class="bi bi-award-fill"></i></div>
                        <div class="bg-light p-2 rounded-circle text-primary"><i class="bi bi-clipboard2-pulse-fill"></i></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5 col-lg-4">
                <div class="expert-card">
                    <div class="expert-photo-wrapper">
                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=300" alt="Kepala Lab" class="expert-photo">
                    </div>
                    <span class="badge bg-info text-dark mb-3 rounded-pill px-3 py-2">Kepala Laboratorium</span>
                    <h5 class="fw-bold mb-1 text-dark">Zora Olivia, S.Farm.</h5>
                    <p class="text-muted small mb-3">Pakar Farmasi & Manajemen Mutu Laboratorium</p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <div class="bg-light p-2 rounded-circle text-primary"><i class="bi bi-eyedropper"></i></div>
                        <div class="bg-light p-2 rounded-circle text-primary"><i class="bi bi-virus"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5 mb-5">
    <div class="p-5 text-center text-white rounded-4 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--ncc-primary) 0%, var(--ncc-secondary) 100%);">
        <!-- Dekorasi Latar Belakang -->
        <i class="bi bi-heart-pulse position-absolute" style="font-size: 15rem; color: white; opacity: 0.05; right: -5%; top: -20%;"></i>
        
        <div class="position-relative z-index-1">
            <h2 class="text-white mb-3 fw-bold">Mulai Perjalanan Sehat Anda!</h2>
            <p class="mb-4 mx-auto" style="opacity: 0.9; max-width: 600px; font-size: 1.1rem;">Daftarkan diri Anda sebagai pasien NCC untuk menikmati kemudahan layanan reservasi jadwal tanpa antre dan akses riwayat konsultasi digital.</p>
            <a href="../login.php" class="btn btn-light text-primary fw-bold rounded-pill px-5 py-3 shadow-sm" style="font-size: 1.1rem;">Daftar / Login Pasien <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
    </div>
</div>

<!-- Modal Login Tetap Sama -->
<div class="modal fade" id="modalLogin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="p-4 text-center text-white" style="background: var(--ncc-secondary);">
                <i class="bi bi-shield-lock-fill display-4 text-warning mb-2"></i>
                <h4 class="fw-bold mb-0">Akses Terbatas</h4>
            </div>
            <div class="p-4 text-center">
                <h5 class="fw-bold text-dark mb-3">Login Diperlukan</h5>
                <p class="text-muted mb-4">Fitur ini (Inbox, Chat, dan Reservasi) adalah layanan eksklusif bagi pasien Tefa NCC. Silakan login ke akun Anda.</p>
                <div class="d-grid gap-2">
                    <a href="../login.php" class="btn btn-primary fw-bold py-2 rounded-pill shadow-sm" style="background: var(--ncc-primary); border: none;">Masuk ke Akun</a>
                    <button type="button" class="btn btn-light fw-bold py-2 rounded-pill border" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>