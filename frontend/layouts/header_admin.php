<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kunci Keamanan Khusus Admin
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "admin") {
    echo "<script>alert('Akses Ditolak!'); window.location.href = '../login.php';</script>";
    exit();
}

include '../koneksi.php'; 
$nama_admin = $_SESSION['nama'];

// Perhitungan notifikasi real-time untuk reservasi masuk 
$q_notif = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM reservasi_2 WHERE status = 'Menunggu Validasi'");
$notif_count = mysqli_fetch_assoc($q_notif)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin NCC - Panel Kendali</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            /* Warna Tema Enterprise Admin */
            --admin-primary: #1e3a8a;          
            --admin-primary-hover: #1e40af;
            --admin-secondary: #0f172a;        
            --sidebar-width: 280px;
            --bg-main: #f8fafc;
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-main); 
            margin: 0; 
            overflow-x: hidden; 
        }

        /* SIDEBAR MODERN */
        .sidebar { 
            position: fixed; top: 0; left: 0; 
            height: 100vh; width: var(--sidebar-width); 
            background: linear-gradient(180deg, var(--admin-secondary) 0%, #1e293b 100%); 
            color: white; z-index: 1000; 
            box-shadow: 4px 0 20px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }
        
        .sidebar-brand { 
            padding: 35px 25px 25px; 
            display: flex; align-items: center; gap: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05); 
            margin-bottom: 20px;
        }
        
        .brand-icon {
            background: rgba(255,255,255,0.08);
            padding: 12px; border-radius: 12px;
            color: #93c5fd;
        }
        
        .brand-text { font-size: 1.15rem; font-weight: 800; letter-spacing: 0.5px; line-height: 1.2; text-transform: uppercase;}
        
        .nav-menu { padding: 0 15px; }
        
        .nav-label { font-size: 0.7rem; font-weight: 700; color: rgba(255,255,255,0.4); text-transform: uppercase; letter-spacing: 1.5px; margin: 25px 0 10px 15px; }
        
        .nav-link { 
            color: rgba(255,255,255,0.6); 
            padding: 12px 20px; margin-bottom: 6px; 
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
            background: linear-gradient(90deg, var(--admin-primary) 0%, var(--admin-primary-hover) 100%); 
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.4);
        }
        .nav-link.active i { color: white; }

        .badge-notif { font-size: 0.65rem; padding: 5px 8px; box-shadow: 0 2px 5px rgba(239, 68, 68, 0.4); }

        /* AREA KONTEN UTAMA */
        .main-content { 
            margin-left: var(--sidebar-width); 
            width: calc(100% - var(--sidebar-width)); 
            min-height: 100vh; 
        }
        
        /* NAVBAR ATAS (TOPBAR) - Diubah menjadi Floating Card */
        .top-navbar-wrapper { padding: 30px 40px 0 40px; }
        .top-navbar { 
            background: white; 
            padding: 15px 30px; 
            display: flex; justify-content: space-between; align-items: center; 
            border-radius: 20px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.03); 
            border: 1px solid rgba(0,0,0,0.02);
        }
        
        .user-profile { display: flex; align-items: center; gap: 15px; cursor: pointer; padding: 5px 10px; border-radius: 12px; transition: 0.3s; }
        .user-profile:hover { background: #f8fafc; }
        .user-avatar { 
            width: 45px; height: 45px; 
            background: var(--admin-secondary); color: white; 
            border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
        }

        .content-body { padding: 40px; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; width: 100%; }
            .top-navbar-wrapper { padding: 20px 20px 0 20px; }
            .content-body { padding: 20px; }
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-shield-lock-fill fs-4"></i></div>
            <div class="brand-text">Admin<br><span style="color:#93c5fd; font-size: 0.8rem; font-weight: 500;">Pusat Data NCC</span></div>
        </div>
        
        <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
        
        <div class="nav-menu">
            <div class="nav-label">Main Dashboard</div>
            
            <a class="nav-link <?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">
                <div class="nav-link-content"><i class="bi bi-grid-1x2-fill"></i> Dasbor Utama</div>
            </a>
            
            <div class="nav-label">Manajemen Operasional</div>

            <a class="nav-link <?= ($current_page == 'kelola_reservasi.php') ? 'active' : ''; ?>" href="kelola_reservasi.php">
                <div class="nav-link-content"><i class="bi bi-calendar-check-fill"></i> Validasi Reservasi</div>
                <?php if($notif_count > 0): ?>
                    <span class="badge bg-danger rounded-pill badge-notif"><?= $notif_count ?></span>
                <?php endif; ?>
            </a>
            
            <a class="nav-link <?= ($current_page == 'kelola_jadwal.php') ? 'active' : ''; ?>" href="kelola_jadwal.php">
                <div class="nav-link-content"><i class="bi bi-clock-fill"></i> Kelola Jadwal Praktek</div>
            </a>

            <div class="nav-label">Database Sistem</div>

            <a class="nav-link <?= ($current_page == 'kelola_pasien.php') ? 'active' : ''; ?>" href="kelola_pasien.php">
                <div class="nav-link-content"><i class="bi bi-people-fill"></i> Data Seluruh Pasien</div>
            </a>

            <a class="nav-link <?= ($current_page == 'laporan_hasil.php') ? 'active' : ''; ?>" href="laporan_hasil.php">
                <div class="nav-link-content"><i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan Hasil Gizi</div>
            </a>

            <div class="mt-5 pt-4">
                <a class="nav-link text-danger border border-danger border-opacity-25" href="../logout.php" onclick="return confirm('Yakin ingin keluar dari panel Admin?')" style="background: rgba(239, 68, 68, 0.05);">
                    <div class="nav-link-content"><i class="bi bi-power"></i> Keluar Sistem</div>
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        
        <div class="top-navbar-wrapper">
            <header class="top-navbar">
                <div>
                    <h5 class="fw-bold text-dark mb-0">
                        <?php 
                            if($current_page == 'dashboard.php') echo 'Ringkasan Operasional';
                            elseif($current_page == 'kelola_reservasi.php') echo 'Validasi Reservasi Pasien';
                            elseif($current_page == 'kelola_jadwal.php') echo 'Manajemen Jadwal Praktek';
                            elseif($current_page == 'kelola_pasien.php') echo 'Manajemen Database Pasien';
                            elseif($current_page == 'laporan_hasil.php') echo 'Laporan & Hasil Konsultasi';
                            else echo 'Panel Kendali Admin';
                        ?>
                    </h5>
                    <p class="text-muted small mb-0"><i class="bi bi-shield-check me-1 text-success"></i> Sistem Berjalan Normal</p>
                </div>
                
                <div class="user-profile">
                    <div class="text-end d-none d-md-block">
                        <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= htmlspecialchars($nama_admin); ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;">Administrator Utama</div>
                    </div>
                    <div class="user-avatar">
                        <i class="bi bi-person-gear"></i>
                    </div>
                </div>
            </header>
        </div>
        
        <div class="content-body">