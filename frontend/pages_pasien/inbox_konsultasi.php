<?php
// 1. Amankan Sesi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Kunci Keamanan Pasien
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "pasien") {
    echo "<script>alert('Akses Ditolak!'); window.location.href = '../login.php';</script>";
    exit();
}

include '../koneksi.php'; 
include '../layouts/header.php'; 

$id_pasien = $_SESSION['id_pasien'];
$nama_pasien = $_SESSION['nama'];

// =========================================================================
// FIX BUG: TAMPILKAN HANYA JIKA LAPORAN BENAR-BENAR "TERKIRIM" ATAU ADA DATA LAMA
// =========================================================================
$query_inbox = mysqli_query($koneksi, "
    SELECT * FROM reservasi_2 
    WHERE id_pasien = '$id_pasien' 
    AND (
        (hasil_konsultasi IS NOT NULL AND hasil_konsultasi != '') 
        OR 
        EXISTS (SELECT 1 FROM hasil WHERE id_reservasi = reservasi_2.id_reservasi AND status_laporan = 'Terkirim')
    )
    ORDER BY tanggal_reservasi DESC
");
?>

<style>
    :root {
        --ncc-primary: #447f98;          
        --ncc-secondary: #324b5c;        
        --ncc-bg: #f8fafc;          
    }
    body { background-color: var(--ncc-bg); font-family: 'Poppins', sans-serif; }
    
    .inbox-hero {
        background: linear-gradient(135deg, var(--ncc-secondary) 0%, var(--ncc-primary) 100%);
        padding: 50px 0 70px 0;
        border-bottom-left-radius: 40px;
        border-bottom-right-radius: 40px;
        color: white;
        margin-bottom: -40px;
    }

    .custom-accordion .accordion-item {
        border: none; border-radius: 20px; margin-bottom: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04); overflow: hidden; background: white;
    }

    .custom-accordion .accordion-button {
        padding: 20px 30px; font-weight: 600; color: var(--ncc-secondary);
        background-color: white; box-shadow: none; border-bottom: 1px solid transparent; transition: 0.3s;
    }

    .custom-accordion .accordion-button:not(.collapsed) {
        background-color: #f8fafc; color: var(--ncc-primary); border-bottom: 1px solid #e2e8f0;
    }

    .custom-accordion .accordion-button::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23324b5c'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
    }

    .accordion-body-custom { padding: 30px; position: relative; }

    .badge-ahli {
        background-color: #e4f1f7; color: var(--ncc-primary);
        padding: 6px 12px; border-radius: 50px; font-weight: 600; font-size: 0.75rem;
    }

    .hasil-box {
        background-color: #fcfdfe; border-left: 4px solid var(--ncc-primary);
        padding: 20px; border-radius: 0 12px 12px 0; margin-top: 15px;
    }

    @media print {
        @page { size: A4 portrait; margin: 15mm; }
        body * { visibility: hidden; } 
        #area-print, #area-print * { visibility: visible; } 
        #area-print { position: absolute; left: 0; top: 0; width: 100%; background: white !important; }
        
        .kop-surat { display: block !important; text-align: center; margin-bottom: 30px; border-bottom: 3px solid black; padding-bottom: 10px; }
        .d-print-none { display: none !important; }
        .accordion-item, .accordion-collapse { display: block !important; height: auto !important; box-shadow: none !important; border: none !important; }
        
        .print-image-container { page-break-before: always !important; width: 100% !important; display: block !important; text-align: center !important; margin-top: 20px !important; }
        .print-image { width: 100% !important; height: auto !important; max-height: 250mm !important; object-fit: contain !important; display: block !important; margin: 0 auto !important; border: none !important; }
    }
</style>

<div class="inbox-hero">
    <div class="container text-center position-relative">
        <a href="beranda.php" class="btn btn-light btn-sm rounded-pill position-absolute top-0 start-0 mt-2 ms-3 text-secondary fw-bold shadow-sm d-none d-md-flex align-items-center">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
        </a>
        
        <h2 class="text-white mb-2 fw-bold">Inbox Konsultasi</h2>
        <p class="mb-0 opacity-75">Riwayat hasil rekomendasi gizi dari Ahli Gizi Anda.</p>
        
        <div class="mt-3 d-md-none">
            <a href="beranda.php" class="btn btn-outline-light btn-sm rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Beranda
            </a>
        </div>
    </div>
</div>

<div class="container mb-5 position-relative">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            <?php if(mysqli_num_rows($query_inbox) == 0): ?>
                <div class="bg-white rounded-4 text-center py-5 shadow-sm border">
                    <i class="bi bi-mailbox2 text-muted" style="font-size: 5rem; opacity: 0.5;"></i>
                    <h5 class="mt-4 fw-bold text-dark">Kotak Masuk Kosong</h5>
                    <p class="text-muted">Anda belum memiliki riwayat konsultasi yang selesai.</p>
                    <a href="reservasi.php" class="btn btn-primary rounded-pill px-4 mt-2">Buat Reservasi Baru</a>
                </div>
            <?php else: ?>
                
                <div class="accordion custom-accordion" id="accordionInbox">
                    <?php 
                    $counter = 0;
                    while($row = mysqli_fetch_assoc($query_inbox)): 
                        $counter++;
                        $is_first = ($counter == 1); 
                        
                        $hasil_teks = $row['hasil_konsultasi'];
                        $file_lampiran = null;
                        
                        // Tarik laporan yang BENAR-BENAR TERKIRIM
                        if (empty($hasil_teks)) {
                            $id_reservasi_sekarang = $row['id_reservasi'];
                            $q_hasil_baru = mysqli_query($koneksi, "SELECT * FROM hasil WHERE id_reservasi = '$id_reservasi_sekarang' AND status_laporan = 'Terkirim'");
                            
                            if (mysqli_num_rows($q_hasil_baru) > 0) {
                                $data_baru = mysqli_fetch_assoc($q_hasil_baru);
                                $hasil_teks = $data_baru['kesimpulan'];
                                $file_lampiran = $data_baru['file_lampiran'];
                            }
                        }
                    ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?= $counter ?>">
                                <button class="accordion-button <?= $is_first ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $counter ?>" aria-expanded="<?= $is_first ? 'true' : 'false' ?>">
                                    <div class="w-100 d-flex justify-content-between align-items-center pe-3 flex-wrap gap-2">
                                        <div>
                                            <i class="bi bi-calendar-check text-primary me-2"></i>
                                            Sesi Tanggal: <span class="fw-bold"><?= date('d F Y', strtotime($row['tanggal_reservasi'])); ?></span>
                                        </div>
                                        <span class="badge-ahli"><i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($row['ahli_gizi'] ?? 'Dietisien NCC'); ?></span>
                                    </div>
                                </button>
                            </h2>

                            <div id="collapse<?= $counter ?>" class="accordion-collapse collapse <?= $is_first ? 'show' : '' ?>" data-bs-parent="#accordionInbox">
                                <div class="accordion-body-custom" id="laporan-<?= $row['id_reservasi']; ?>">
                                    
                                    <div class="kop-surat d-none">
                                        <h2 style="margin:0; color: #324b5c;">NUTRITION CARE CENTER (NCC) POLIJE</h2>
                                        <p style="margin:5px 0 0 0;">Laporan Hasil Konsultasi Gizi & Rekomendasi Diet</p>
                                        <p style="margin:0; font-size: 12px;">Tanggal Konsultasi: <?= date('d F Y', strtotime($row['tanggal_reservasi'])); ?></p>
                                    </div>

                                    <div class="row mb-4 border-bottom pb-3">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <p class="small text-muted mb-1 fw-bold">Nama Pasien:</p>
                                            <p class="fw-bold text-dark mb-0"><?= htmlspecialchars($nama_pasien); ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="small text-muted mb-1 fw-bold">Keluhan Awal:</p>
                                            <p class="small text-dark border p-2 rounded bg-light mb-0"><?= nl2br(htmlspecialchars($row['keluhan'])); ?></p>
                                        </div>
                                    </div>

                                    <div>
                                        <h6 class="fw-bold text-primary"><i class="bi bi-clipboard2-pulse me-2"></i>Rekomendasi Dietisien:</h6>
                                        <div class="hasil-box text-dark mb-3">
                                            <?= nl2br(htmlspecialchars($hasil_teks)); ?>
                                        </div>
                                    </div>

                                    <?php if(!empty($file_lampiran)): 
                                        $ext = strtolower(pathinfo($file_lampiran, PATHINFO_EXTENSION));
                                        if (in_array($ext, ['jpg', 'jpeg', 'png'])):
                                    ?>
                                        <div class="mt-4 pt-3 print-image-container">
                                            <h6 class="fw-bold text-secondary small d-print-none"><i class="bi bi-image me-2"></i>Dokumen Panduan (Menu/Brosur):</h6>
                                            <img src="../assets/dokumen_hasil/<?= $file_lampiran ?>" class="img-fluid rounded border print-image" alt="Lampiran Gizi" style="max-height: 400px; object-fit: contain;">
                                        </div>
                                    <?php endif; endif; ?>

                                    <div class="mt-4 d-print-none d-flex justify-content-end gap-2 flex-wrap border-top pt-4">
                                        <?php if(!empty($file_lampiran)): ?>
                                            <a href="../assets/dokumen_hasil/<?= $file_lampiran ?>" download class="btn btn-outline-primary px-4 fw-bold rounded-pill">
                                                <i class="bi bi-download me-1"></i>Unduh Gambar
                                            </a>
                                        <?php endif; ?>
                                        <button onclick="cetakLaporan('laporan-<?= $row['id_reservasi']; ?>')" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm">
                                            <i class="bi bi-printer-fill me-1"></i>Cetak Laporan
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function cetakLaporan(elemenId) {
    var areaPrint = document.getElementById(elemenId);
    
    var kopSurat = areaPrint.querySelector('.kop-surat');
    if (kopSurat) kopSurat.classList.remove('d-none');
    
    areaPrint.setAttribute('id', 'area-print');
    
    setTimeout(function() {
        window.print();
        areaPrint.setAttribute('id', elemenId);
        if (kopSurat) kopSurat.classList.add('d-none');
    }, 500); 
}
</script>

<?php include '../layouts/footer.php'; ?>