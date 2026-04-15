<?php 
// 1. Memulai session untuk akses data login
session_start();

// 2. Menghubungkan ke database
include '../koneksi.php'; 

/**
 * 3. PROTEKSI KEAMANAN TINGKAT TINGGI
 * Jika session 'status' atau 'id_pasien' tidak ditemukan, 
 * user akan dipaksa keluar lewat logout.php untuk membersihkan sisa session yang rusak.
 */
if (!isset($_SESSION['status']) || !isset($_SESSION['id_pasien']) || $_SESSION['status'] != "login") {
    header("location:../logout.php");
    exit();
}

// 4. MENGAMBIL DATA REAL-TIME DARI DATABASE
$id_user = $_SESSION['id_pasien'];
$query   = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien = '$id_user'");
$user    = mysqli_fetch_assoc($query);

/**
 * 5. JARING PENGAMAN DATA (SAFETY CHECK)
 * Jika database mengembalikan nilai kosong (misal akun baru), 
 * kita set variabel default agar tidak muncul error "Undefined array key".
 */
$nama_pasien = $user['nama_pasien'] ?? $_SESSION['nama'];
$berat       = $user['berat_badan'] ?? 0;
$tinggi      = $user['tinggi_badan'] ?? 0;
$bmi         = $user['bmi'] ?? 0;
$kalori      = $user['kalori_harian'] ?? 0;

// 6. Menyisipkan Header Layout
include '../layouts/header.php'; 
?>

<style>
    /* Hero Curved (Identik dengan Beranda Pengunjung) */
    .hero-curved {
        background: linear-gradient(135deg, var(--ice-blue) 0%, var(--glacier) 100%);
        border-bottom-left-radius: 40px;
        border-bottom-right-radius: 40px;
        padding: 40px 0 80px;
        margin-bottom: -50px;
        position: relative;
        z-index: 1;
    }

    /* Grid Menu Lingkaran (Identik dengan Beranda Pengunjung) */
    .menu-app-wrapper {
        position: relative;
        z-index: 2;
    }
    .menu-circle {
        width: 65px;
        height: 65px;
        border-radius: 50%;
        border: 2px solid var(--turquoise);
        background-color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(68, 127, 152, 0.1);
    }
    .menu-circle i {
        font-size: 1.8rem;
        color: var(--slate-blue);
    }
    .menu-item:hover .menu-circle {
        background-color: var(--turquoise);
        transform: translateY(-5px);
    }
    .menu-item:hover .menu-circle i {
        color: var(--white);
    }
    .menu-text {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-dark);
        line-height: 1.2;
    }

    /* Card Statistik Real-Time */
    .stat-card-real {
        background: var(--white);
        border-radius: 20px;
        padding: 25px;
        border: 1px solid var(--platinum);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        text-align: center;
        height: 100%;
        transition: 0.3s;
    }
    .stat-card-real:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(68, 127, 152, 0.1);
    }
    .stat-value {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--turquoise);
        display: block;
    }
</style>

<section class="hero-curved">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm border border-light">
                    <div>
                        <h4 class="fw-bold text-turquoise mb-1">Halo, <?= $nama_pasien ?>! 👋</h4>
                        <p class="text-muted small mb-0">Selamat datang kembali di Dashboard NCC Polije</p>
                    </div>
                    <div class="bg-ice-blue rounded-circle p-3 text-turquoise shadow-sm">
                        <i class="bi bi-person-badge-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="menu-app-wrapper mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white p-4 rounded-4 shadow-sm border border-light">
                    <div class="row row-cols-3 row-cols-md-4 g-4 text-center">
                        
                        <div class="col menu-item">
                            <a href="chat_room.php" class="text-decoration-none">
                                <div class="menu-circle"><i class="bi bi-chat-dots-fill"></i></div>
                                <div class="menu-text">Chat Ahli<br>Gizi</div>
                            </a>
                        </div>
                        
                        <div class="col menu-item">
                            <a href="inbox_konsultasi.php" class="text-decoration-none">
                                <div class="menu-circle position-relative">
                                    <i class="bi bi-envelope-check-fill"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">2</span>
                                </div>
                                <div class="menu-text">Inbox<br>Pesan</div>
                            </a>
                        </div>
                        
                        <div class="col menu-item">
                            <a href="../pages_pengunjung/artikel.php" class="text-decoration-none">
                                <div class="menu-circle"><i class="bi bi-journal-text"></i></div>
                                <div class="menu-text">Artikel<br>Edukasi</div>
                            </a>
                        </div>
                        
                        <div class="col menu-item">
                            <a href="profil.php" class="text-decoration-none">
                                <div class="menu-circle"><i class="bi bi-person-bounding-box"></i></div>
                                <div class="menu-text">Profil<br>Data Gizi</div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-5 pb-5">
    <div class="container">
        <h5 class="fw-bold text-dark mb-4 text-center">Analisis Gizi Terkini</h5>
        <div class="row g-4 justify-content-center">
            
            <div class="col-6 col-md-3">
                <div class="stat-card-real">
                    <small class="text-muted d-block mb-1">Status BMI</small>
                    <span class="stat-value"><?= $bmi ?></span>
                    <?php 
                        if($bmi <= 0) { $status = "Data Kosong"; $color = "text-muted"; }
                        else if($bmi < 18.5) { $status = "Kurus"; $color = "text-warning"; }
                        else if($bmi < 25) { $status = "Normal"; $color = "text-success"; }
                        else if($bmi < 30) { $status = "Berlebih"; $color = "text-warning"; }
                        else { $status = "Obesitas"; $color = "text-danger"; }
                    ?>
                    <small class="<?= $color ?> fw-bold"><?= $status ?></small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card-real">
                    <small class="text-muted d-block mb-1">Target Kalori</small>
                    <span class="stat-value"><?= number_format($kalori) ?></span>
                    <small class="text-muted">Kkal / hari</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card-real">
                    <small class="text-muted d-block mb-1">Berat Badan</small>
                    <span class="stat-value"><?= $berat ?></span>
                    <small class="text-muted">kg</small>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card-real">
                    <small class="text-muted d-block mb-1">Tinggi Badan</small>
                    <span class="stat-value"><?= $tinggi ?></span>
                    <small class="text-muted">cm</small>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include '../layouts/footer.php'; ?>