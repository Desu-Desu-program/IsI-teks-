<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman: Hanya Ahli Gizi yang boleh masuk
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "ahli_gizi") {
    header("Location: ../login.php");
    exit();
}

include '../koneksi.php'; 

$id_gizi   = isset($_SESSION['id_ahli_gizi']) ? $_SESSION['id_ahli_gizi'] : 0;
$nama_gizi = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Dietisien NCC';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Dietisien - NCC Polije</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --ncc-primary: #447f98;          
            --ncc-primary-hover: #3a6b80;
            --ncc-secondary: #2c3e50;        
            --sidebar-width: 280px;
            --bg-main: #f4f7f6;
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-main); 
            margin: 0; 
            overflow-x: hidden; 
        }

        /* SIDEBAR MODERN */
        .sidebar { 
            position: fixed; 
            top: 0; left: 0; 
            height: 100vh; width: var(--sidebar-width); 
            background: linear-gradient(180deg, var(--ncc-secondary) 0%, #1a252f 100%); 
            color: white; 
            z-index: 1000; 
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .sidebar-brand { 
            padding: 35px 25px 25px; 
            display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05); 
            margin-bottom: 20px;
        }
        .brand-icon {
            background: rgba(255,255,255,0.1);
            padding: 10px; border-radius: 12px;
            color: #bad6e3;
        }
        .brand-text { font-size: 1.2rem; font-weight: 800; letter-spacing: 0.5px; line-height: 1.2; }
        
        .nav-menu { padding: 0 15px; }
        .nav-label { font-size: 0.7rem; font-weight: 700; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 10px 15px; }
        
        .nav-link { 
            color: rgba(255,255,255,0.6); 
            padding: 12px 20px; margin-bottom: 8px; 
            border-radius: 12px; 
            display: flex; align-items: center; justify-content: space-between;
            text-decoration: none; font-size: 0.95rem; font-weight: 500;
            transition: all 0.3s ease; 
        }
        .nav-link-content { display: flex; align-items: center; gap: 15px; }
        .nav-link i { font-size: 1.2rem; transition: transform 0.3s ease; }
        
        /* Efek Hover & Active */
        .nav-link:hover { 
            color: white; 
            background-color: rgba(255,255,255,0.05); 
            transform: translateX(5px);
        }
        .nav-link.active { 
            color: white; 
            background: linear-gradient(90deg, var(--ncc-primary) 0%, var(--ncc-primary-hover) 100%); 
            box-shadow: 0 4px 15px rgba(68,127,152,0.4);
        }
        .nav-link.active i { color: white; }

        /* AREA KONTEN UTAMA */
        .main-content { 
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width)); 
            min-height: 100vh; 
            padding: 30px 40px; 
        }
        
        /* NAVBAR ATAS (TOPBAR) */
        .top-navbar { 
            background: white; 
            padding: 15px 30px; 
            display: flex; justify-content: space-between; align-items: center; 
            border-radius: 20px; margin-bottom: 40px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.02); 
            border: 1px solid rgba(0,0,0,0.02);
        }
        .user-profile { display: flex; align-items: center; gap: 15px; cursor: pointer; padding: 5px 10px; border-radius: 12px; transition: 0.3s; }
        .user-profile:hover { background: #f8fafc; }
        .user-avatar { 
            width: 45px; height: 45px; 
            background: var(--ncc-primary-hover); color: white; 
            border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(68,127,152,0.2);
        }
        
        /* Notifikasi Animasi */
        .badge-pulse { animation: pulse 2s infinite; }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
            /* Tambahkan logika toggle sidebar jika perlu untuk mobile */
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-shield-plus fs-3"></i></div>
            <div class="brand-text">Panel<br><span style="color:#bad6e3;">Dietisien NCC</span></div>
        </div>
        
        <div class="nav-menu">
            <div class="nav-label">Menu Utama</div>
            
            <a class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                <div class="nav-link-content"><i class="bi bi-grid-1x2-fill"></i> Ringkasan Sesi</div>
            </a>
            
            <a class="nav-link <?= ($current_page == 'jadwal_konsultasi.php' || $current_page == 'input_hasil.php') ? 'active' : ''; ?>" href="jadwal_konsultasi.php">
                <div class="nav-link-content"><i class="bi bi-calendar2-check-fill"></i> Antrean Pasien</div>
            </a>
            
            <a class="nav-link <?= ($current_page == 'riwayat_konsultasi.php' || $current_page == 'edit_hasil.php') ? 'active' : ''; ?>" href="riwayat_konsultasi.php">
                <div class="nav-link-content"><i class="bi bi-folder-check"></i> Rekam Medis</div>
            </a>

            <div class="nav-label mt-4">Interaksi Pasien</div>
            
            <a class="nav-link <?= ($current_page == 'chat_room.php') ? 'active' : ''; ?>" href="chat_room.php">
                <div class="nav-link-content"><i class="bi bi-chat-dots-fill"></i> Ruang Konsultasi</div>
            </a>

            <div class="mt-5 pt-4">
                <a class="nav-link text-danger border border-danger border-opacity-25" href="../logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')" style="background: rgba(239, 68, 68, 0.05);">
                    <div class="nav-link-content"><i class="bi bi-box-arrow-left"></i> Keluar Sistem</div>
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        
        <header class="top-navbar">
            <div>
                <h5 class="fw-bold text-dark mb-0">Portal Layanan Gizi</h5>
                <p class="text-muted small mb-0"><i class="bi bi-calendar3 me-1"></i> <?= date('l, d F Y'); ?></p>
            </div>
            
            <div class="user-profile">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= htmlspecialchars($nama_gizi); ?></div>
                    <div class="text-muted" style="font-size: 0.75rem;">Ahli Gizi (Dietisien)</div>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr($nama_gizi, 0, 1)); ?>
                </div>
            </div>
        </header>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>