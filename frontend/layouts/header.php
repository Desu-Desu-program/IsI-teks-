<?php
// PERBAIKAN BUG 1: Pindahkan ini_set ke dalam blok IF agar tidak bentrok
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_path', '/');
    session_start();
}

// -------------------------------------------------------------
// LOGIKA PATHING ABSOLUT (Anti-Error 404)
// -------------------------------------------------------------
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'];
$base_folder = '/ncc'; // Pastikan ini sesuai dengan nama folder Anda
$app_path = $protocol . $domainName . $base_folder . '/frontend';

// Definisi Link yang pasti akurat darimanapun file ini dipanggil
$link_beranda = $app_path . '/pages_pengunjung/beranda.php';
$link_reservasi = $app_path . '/pages_pasien/reservasi.php';
$link_profil = $app_path . '/pages_pasien/profil.php';
$link_logout = $app_path . '/logout.php'; 
$link_login = $app_path . '/login.php';   

// Cek status login
$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] === "login";
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pasien';

// Untuk mendeteksi halaman aktif
$current_url = $_SERVER['PHP_SELF'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tefa NCC - Politeknik Negeri Jember</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --turquoise: #447f98;
            --slate-blue: #324b5c;
            --ice-blue: #e4f1f7;
            --glacier: #bad6e3;    
            --platinum: #e2e8f0;   
            --white: #ffffff;
            --text-dark: #2d3436;
        }

        /* PERBAIKAN BUG 2: Class Utility untuk Warna Kustom */
        .bg-turquoise { background-color: var(--turquoise) !important; }
        .text-turquoise { color: var(--turquoise) !important; }
        .bg-slate-blue { background-color: var(--slate-blue) !important; }
        .text-slate-blue { color: var(--slate-blue) !important; }
        .bg-ice-blue { background-color: var(--ice-blue) !important; }
        .bg-platinum { background-color: var(--platinum) !important; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fcfdfe;
            color: var(--text-dark);
            margin: 0; padding: 0;
            overflow-x: hidden;
        }

        /* Top Bar Jam Buka */
        .top-info-bar {
            background-color: var(--slate-blue);
            color: white;
            font-size: 0.75rem;
            padding: 8px 0;
            font-weight: 400;
        }

        /* Navbar Master */
        .navbar-ncc {
            background-color: var(--white);
            padding: 12px 0;
            border-bottom: 1px solid var(--ice-blue);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 1050; 
        }

        /* BAGIAN KIRI: Logo + Beranda menyatu */
        .nav-left-group {
            display: flex;
            align-items: center;
            gap: 20px; 
        }

        .navbar-brand-ncc {
            font-weight: 700;
            color: var(--turquoise) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 1.25rem;
            transition: transform 0.3s;
        }
        .navbar-brand-ncc:hover { transform: scale(1.02); }

        .nav-link-ncc {
            color: var(--slate-blue);
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: 0.3s;
            padding: 6px 12px;
            border-radius: 8px;
        }
        .nav-link-ncc:hover, .nav-link-ncc.active {
            color: var(--turquoise);
            font-weight: 600;
            background-color: rgba(68, 127, 152, 0.05); 
        }

        /* BAGIAN KANAN: Grup Tombol Akun */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-profil-header {
            background-color: var(--ice-blue);
            color: var(--slate-blue);
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }
        .btn-profil-header:hover {
            background-color: rgba(68, 127, 152, 0.1);
            color: var(--turquoise);
        }

        .btn-logout-header {
            color: #ef4444; 
            border-radius: 50px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: 0.3s;
            border: 1px solid #ef4444;
        }
        .btn-logout-header:hover {
            background-color: #ef4444;
            color: var(--white);
        }

        .btn-login-header {
            background-color: var(--turquoise);
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
            border: none;
        }
        .btn-login-header:hover {
            background-color: var(--slate-blue);
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .top-info-bar span.jam-teks { display: none; }
            .nav-link-desktop { display: none; }
            .header-actions { 
                margin-top: 15px; 
                padding-top: 15px;
                border-top: 1px solid var(--ice-blue);
                justify-content: flex-start; 
                width: 100%; 
            }
        }
        
        .nav-link-mobile { display: none; }
        @media (max-width: 991px) {
            .nav-link-mobile { display: block; padding-bottom: 10px; }
        }
    </style>
</head>
<body>

    <div class="top-info-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex gap-3">
                <span class="jam-teks"><i class="bi bi-clock-fill me-1"></i> Sen - Kam: 08:00 - 15:00</span>
                <span class="d-none d-md-inline jam-teks">|</span>
                <span class="jam-teks"><i class="bi bi-clock me-1"></i> Jum - Sab: 08:00 - 12:00</span>
                <span class="d-inline d-md-none"><i class="bi bi-clock-fill me-1"></i> Layanan Buka</span>
            </div>
            <div>
                <i class="bi bi-geo-alt-fill me-1"></i> Polije, Jember
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-ncc sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            
            <div class="nav-left-group">
                <a href="<?= $link_beranda ?>" class="navbar-brand-ncc">
                    <i class="bi bi-heart-pulse-fill fs-3 text-danger"></i>
                    <span>Tefa NCC Polije</span>
                </a>
                <a class="nav-link-ncc nav-link-desktop <?= (strpos($current_url, 'beranda.php') !== false) ? 'active' : '' ?>" href="<?= $link_beranda ?>"></a>
            </div>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUtama">
                <i class="bi bi-list fs-1 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarUtama">
                
                <div class="nav-link-mobile">
                     <a class="nav-link-ncc <?= (strpos($current_url, 'beranda.php') !== false) ? 'active' : '' ?>" href="<?= $link_beranda ?>">Beranda</a>
                </div>

                <div class="header-actions ms-auto">
                    <?php if($is_logged_in): ?>
                        <a href="<?= $link_profil ?>" class="btn-profil-header">
                            <i class="bi bi-person-circle me-2 fs-5"></i> 
                            <?= htmlspecialchars($nama_user) ?>
                        </a>
                        <a href="<?= $link_logout ?>" class="btn-logout-header" onclick="return confirm('Apakah Anda yakin ingin keluar dari akun?')">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="<?= $link_login ?>" class="btn-login-header">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login 
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>