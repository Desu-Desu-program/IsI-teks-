<?php 
session_start();
include '../koneksi.php'; 

// Proteksi Keamanan: Wajib Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit();
}

$id_user = $_SESSION['id_pasien'];

// Ambil data user
$query_user = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien = '$id_user'");
$user = mysqli_fetch_assoc($query_user);

// Tangkap ID Dokumen dari URL
$id_laporan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/**
 * =========================================================
 * DATA DUMMY DOKUMEN LENGKAP (Simulasi Database)
 * =========================================================
 */
$database_dokumen = [
    1 => [
        "tanggal" => "26 Februari 2026", "waktu" => "14:30 WIB", "kategori" => "Rencana Diet",
        "judul" => "Resume Konsultasi & Rekomendasi Diet Defisit Kalori",
        "ahli_gizi" => "M Rizal Permadi, S.Gz., M.Gizi",
        "isi_lengkap" => "<p>Halo Bapak/Ibu <strong>".$user['nama_pasien']."</strong>,</p>
                          <p>Berdasarkan hasil tatap muka dan evaluasi antropometri kita hari ini, fokus utama Anda adalah menurunkan berat badan secara bertahap demi mencapai BMI ideal. Target kita adalah penurunan 2-3 kg dalam bulan pertama.</p>
                          <p><strong>Rekomendasi Pola Makan (1.800 Kkal/hari):</strong></p>
                          <ul>
                            <li><strong>Sarapan (07:00):</strong> 4 sdm Oatmeal, 1 buah pisang, dan 1 butir telur rebus.</li>
                            <li><strong>Makan Siang (12:30):</strong> Nasi merah 100g (1 centong), Dada ayam panggang/rebus 150g, dan Sayur bayam rebus semangkuk penuh.</li>
                            <li><strong>Selingan Sore (15:30):</strong> Buah potong (Pepaya/Melon) atau Yoghurt rendah lemak.</li>
                            <li><strong>Makan Malam (19:00):</strong> Salad sayur dengan dressing olive oil atau ikan bakar.</li>
                          </ul>
                          <p>Hindari makanan yang digoreng (deep fried) dan kurangi asupan gula tambahan dari minuman kemasan. Jika Anda merasa lapar di luar jam makan, perbanyak minum air putih hangat.</p>
                          <p>Silakan lihat lampiran panduan visual 'Isi Piringku' di bawah dokumen ini sebagai referensi porsi makan Anda di rumah.</p>",
        "ada_lampiran" => true,
        "gambar_lampiran" => "https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=800&q=80"
    ],
    2 => [
        "tanggal" => "10 Februari 2026", "waktu" => "09:15 WIB", "kategori" => "Evaluasi Fisik",
        "judul" => "Hasil Evaluasi Komposisi Lemak Tubuh Bulan Ini",
        "ahli_gizi" => "Zora Olivia S. Farm., M. Farm.",
        "isi_lengkap" => "<p>Selamat pagi,</p><p>Grafik penurunan berat badan Anda sudah sangat baik. Namun massa otot sedikit menurun berdasarkan pengukuran bioimpedansi (BIA) terakhir. Saya menyarankan untuk menambah asupan protein harian sebanyak 15% dari total kalori Anda untuk mencegah penyusutan otot lebih lanjut.</p><p>Tetap pertahankan jadwal olahraga ringan 3x seminggu.</p>",
        "ada_lampiran" => false,
        "gambar_lampiran" => ""
    ],
    3 => [
        "tanggal" => "15 Januari 2026", "waktu" => "11:00 WIB", "kategori" => "Panduan Khusus",
        "judul" => "Daftar Pantangan Makanan & Manajemen Alergi",
        "ahli_gizi" => "M Rizal Permadi, S.Gz., M.Gizi",
        "isi_lengkap" => "<p>Sesuai keluhan ruam yang Anda sampaikan di klinik, ini adalah daftar bahan makanan yang wajib Anda hindari selama 2 minggu ke depan. Termasuk produk olahan laut (Seafood), udang, kepiting, dan cumi.</p><p>Gunakan protein alternatif seperti tahu, tempe, dan daging ayam tanpa kulit. Saya lampirkan tabel substitusi makanan aman di bawah ini.</p>",
        "ada_lampiran" => true,
        "gambar_lampiran" => "https://images.unsplash.com/photo-1505253716362-afaea1d3d1af?auto=format&fit=crop&w=800&q=80"
    ]
];

// Cari dokumen berdasarkan ID
$dokumen = isset($database_dokumen[$id_laporan]) ? $database_dokumen[$id_laporan] : null;

// Jika ID tidak ditemukan, kembalikan ke inbox
if(!$dokumen) {
    echo "<script>alert('Dokumen tidak ditemukan!'); window.location='inbox_konsultasi.php';</script>";
    exit();
}

include '../layouts/header.php'; 
?>

<style>
    body { background-color: #f1f5f9; }

    /* =========================================
       NEW: TOP NAV DOKUMEN (BIRU KONTRAST)
       ========================================= */
    .top-nav-doc {
        background-color: var(--slate-blue); /* Latar belakang jadi biru gelap */
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        padding: 15px 0;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    /* Mengubah warna link kembali jadi putih agar terbaca */
    .top-nav-doc a {
        color: #ffffff !important;
        transition: 0.3s;
    }
    .top-nav-doc a:hover {
        color: var(--turquoise) !important;
    }

    /* =========================================
       KERTAS DOKUMEN (KOP SURAT)
       ========================================= */
    .paper-document {
        background-color: #ffffff;
        max-width: 800px;
        margin: 40px auto;
        padding: 50px 60px;
        border-radius: 8px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        position: relative;
    }
    .paper-document::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 8px; background: linear-gradient(90deg, var(--turquoise), var(--slate-blue)); border-top-left-radius: 8px; border-top-right-radius: 8px;
    }

    /* KOP SURAT (Letterhead) */
    .doc-kop { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px double #cbd5e1; padding-bottom: 20px; margin-bottom: 30px; }
    .doc-kop-logo { display: flex; align-items: center; gap: 15px; }
    .doc-kop-logo i { font-size: 3rem; color: var(--turquoise); }
    .doc-kop-text h2 { font-size: 1.4rem; font-weight: 800; color: var(--slate-blue); margin: 0; letter-spacing: -0.5px; }
    .doc-kop-text p { font-size: 0.85rem; color: #64748b; margin: 0; }
    .doc-kop-right { text-align: right; font-size: 0.85rem; color: #64748b; }

    /* INFO PASIEN & DOKUMEN */
    .doc-meta-info { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .meta-row { display: flex; flex-direction: column; }
    .meta-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 700; color: #94a3b8; margin-bottom: 3px; }
    .meta-value { font-size: 0.95rem; font-weight: 600; color: #1e293b; }

    /* ISI KONTEN (Teks Resume) */
    .doc-body-title { font-size: 1.3rem; font-weight: 800; color: #1e293b; margin-bottom: 20px; line-height: 1.4; text-align: center; }
    .doc-body-text { font-size: 1rem; color: #334155; line-height: 1.8; margin-bottom: 40px; text-align: justify; }
    .doc-body-text p { margin-bottom: 15px; }
    .doc-body-text ul { padding-left: 20px; margin-bottom: 15px; }
    .doc-body-text li { margin-bottom: 8px; }

    /* LAMPIRAN GAMBAR */
    .doc-attachment-area { margin-top: 30px; border-top: 1px dashed #cbd5e1; padding-top: 30px; }
    .attachment-title { font-size: 1rem; font-weight: 700; color: var(--slate-blue); margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
    .attachment-img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

    /* TANDA TANGAN (Sign Off) */
    .doc-sign { margin-top: 50px; text-align: right; float: right; width: 250px; }
    .doc-sign p { margin-bottom: 5px; color: #475569; font-size: 0.95rem; }
    .sign-space { height: 80px; background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="50"><path d="M10 40 Q 30 10 50 40 T 90 20" stroke="%23cbd5e1" stroke-width="2" fill="none"/></svg>'); background-repeat: no-repeat; background-position: center; opacity: 0.5; }
    .sign-name { font-weight: 800; color: #1e293b; text-decoration: underline; }

    /* Tombol Cetak */
    .btn-action-float { position: fixed; bottom: 40px; right: 40px; z-index: 99; display: flex; gap: 15px; }
    .btn-print { background: var(--slate-blue); color: white; border: none; padding: 15px 25px; border-radius: 50px; font-weight: 700; box-shadow: 0 10px 20px rgba(50, 75, 92, 0.3); transition: 0.3s; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .btn-print:hover { background: var(--turquoise); transform: translateY(-3px); }

    @media (max-width: 768px) {
        .paper-document { margin: 20px 15px; padding: 30px 20px; }
        .doc-kop { flex-direction: column; text-align: center; gap: 15px; }
        .doc-kop-right { text-align: center; }
        .doc-meta-info { grid-template-columns: 1fr; }
        .doc-sign { float: none; width: 100%; text-align: left; margin-top: 40px; }
        .btn-action-float { bottom: 20px; right: 20px; }
    }

    @media print {
        body { background: white; margin: 0; padding: 0; }
        .top-nav-doc, .btn-action-float, footer, .navbar-ncc, .top-info-bar { display: none !important; }
        .paper-document { box-shadow: none; border: none; margin: 0; padding: 0; max-width: 100%; }
        .paper-document::before { display: none; }
    }
</style>

<div class="top-nav-doc">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="inbox_konsultasi.php" class="text-decoration-none fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left-circle fs-4"></i> Kembali ke Inbox
        </a>
        <span class="badge bg-ice-blue text-turquoise border border-glacier px-3 py-2 rounded-pill shadow">Dokumen Resmi</span>
    </div>
</div>

<div class="container pb-5">
    <div class="paper-document">
        
        <div class="doc-kop">
            <div class="doc-kop-logo">
                <i class="bi bi-heart-pulse-fill"></i>
                <div class="doc-kop-text">
                    <h2>Nutrition Care Center</h2>
                    <p>Politeknik Negeri Jember (NCC Polije)</p>
                </div>
            </div>
            <div class="doc-kop-right">
                <p class="mb-1"><i class="bi bi-geo-alt-fill"></i> Jl. Mastrip, Sumbersari, Jember</p>
                <p class="mb-0"><i class="bi bi-telephone-fill"></i> +62 812-3456-7890</p>
            </div>
        </div>

        <div class="doc-meta-info">
            <div class="meta-row">
                <span class="meta-label">Nama Pasien / ID</span>
                <span class="meta-value"><?= $user['nama_pasien'] ?> (#<?= str_pad($user['id_pasien'], 4, '0', STR_PAD_LEFT) ?>)</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Ahli Gizi Bertugas</span>
                <span class="meta-value"><?= $dokumen['ahli_gizi'] ?></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Tanggal Terbit</span>
                <span class="meta-value"><?= $dokumen['tanggal'] ?> (<?= $dokumen['waktu'] ?>)</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Kategori Dokumen</span>
                <span class="meta-value text-turquoise"><i class="bi bi-tag-fill me-1"></i> <?= $dokumen['kategori'] ?></span>
            </div>
        </div>

        <h3 class="doc-body-title"><?= strtoupper($dokumen['judul']) ?></h3>

        <div class="doc-body-text">
            <?= $dokumen['isi_lengkap'] ?>
        </div>

        <?php if($dokumen['ada_lampiran'] && !empty($dokumen['gambar_lampiran'])): ?>
            <div class="doc-attachment-area">
                <div class="attachment-title">
                    <i class="bi bi-paperclip fs-5"></i> Lampiran Visual / Dokumen
                </div>
                <img src="<?= $dokumen['gambar_lampiran'] ?>" alt="Lampiran Hasil Gizi" class="attachment-img shadow">
            </div>
        <?php endif; ?>

        <div class="doc-sign">
            <p>Jember, <?= date('d F Y', strtotime($dokumen['tanggal'])) ?></p>
            <p>Ahli Gizi Penanggung Jawab,</p>
            <div class="sign-space"></div>
            <p class="sign-name"><?= $dokumen['ahli_gizi'] ?></p>
            <p style="font-size: 0.75rem; color: #94a3b8;">SIPP: 199X.XXXX.XXXX</p>
        </div>
        
        <div class="clearfix"></div> 

    </div>
</div>

<div class="btn-action-float">
    <button onclick="window.print()" class="btn-print" title="Cetak atau Simpan sebagai PDF">
        <i class="bi bi-printer-fill fs-5"></i> <span class="d-none d-md-inline">Cetak Dokumen</span>
    </button>
</div>

<?php include '../layouts/footer.php'; ?>