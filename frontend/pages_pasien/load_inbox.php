<?php 
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    echo "<div class='alert alert-danger'>Sesi telah habis. Silakan login ulang.</div>";
    exit();
}

$id_user = $_SESSION['id_pasien'];

$query_hasil = mysqli_query($koneksi, "
    SELECT h.*, r.ahli_gizi, r.tanggal_reservasi 
    FROM hasil_konsultasi h 
    JOIN reservasi_2 r ON h.reservasi_id = r.id_reservasi 
    WHERE r.id_pasien = '$id_user' 
    ORDER BY h.waktu_selesai DESC
");

if(mysqli_num_rows($query_hasil) > 0): 
?>
    <div class="email-container shadow-sm">
        <div class="accordion accordion-flush" id="inboxAccordion">
            
            <?php while($hasil = mysqli_fetch_assoc($query_hasil)): ?>
                <div class="accordion-item border-bottom">
                    
                    <h2 class="accordion-header" id="heading<?= $hasil['id'] ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $hasil['id'] ?>" aria-expanded="false" aria-controls="collapse<?= $hasil['id'] ?>">
                            
                            <div class="d-flex w-100 align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                        <i class="bi bi-person-fill fs-4"></i>
                                    </div>
                                </div>
                                
                                <div class="flex-grow-1 overflow-hidden pe-3">
                                    <div class="email-subject">Ahli Gizi: <?= $hasil['ahli_gizi'] ?></div>
                                    <div class="email-preview text-muted d-none d-md-block">
                                        <span class="fw-medium text-dark me-1">Diagnosa:</span> <?= strip_tags($hasil['diagnosa_gizi']) ?>
                                    </div>
                                </div>
                                
                                <div class="text-end ms-auto flex-shrink-0" style="min-width: 100px;">
                                    <div class="email-time mb-1"><?= date('d M Y', strtotime($hasil['tanggal_reservasi'])) ?></div>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill" style="font-size: 0.65rem;">Selesai</span>
                                </div>
                            </div>

                        </button>
                    </h2>
                    
                    <div id="collapse<?= $hasil['id'] ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $hasil['id'] ?>" data-bs-parent="#inboxAccordion">
                        <div class="accordion-body">
                            
                            <div class="row g-4">
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <span class="detail-label"><i class="bi bi-clipboard2-pulse me-1"></i> Hasil Diagnosa Gizi</span>
                                        <div class="detail-text bg-white p-3 rounded-3 border">
                                            <?= nl2br($hasil['diagnosa_gizi']) ?>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <span class="detail-label"><i class="bi bi-card-checklist me-1"></i> Panduan & Intervensi Diet</span>
                                        <div class="detail-text bg-white p-3 rounded-3 border">
                                            <?= nl2br($hasil['saran_intervensi']) ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="bg-white border rounded-3 p-4 text-center h-100 d-flex flex-column justify-content-center">
                                        <i class="bi bi-fire text-danger fs-1 mb-2"></i>
                                        <span class="detail-label text-dark">Target Kalori Harian</span>
                                        <h2 class="fw-bold text-dark mb-0"><?= number_format($hasil['kebutuhan_kalori']) ?> <span class="fs-6 fw-normal text-muted">Kkal</span></h2>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-3 border-top text-end">
                                <a href="cetak_hasil.php?id_hasil=<?= $hasil['id'] ?>" target="_blank" class="btn btn-outline-primary fw-medium rounded-pill px-4 shadow-sm btn-sm">
                                    <i class="bi bi-printer me-1"></i> Cetak Dokumen PDF
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            <?php endwhile; ?>
            
        </div>
    </div>

<?php else: ?>
    <div class="text-center py-5 bg-white rounded-4 border shadow-sm">
        <i class="bi bi-inbox text-muted opacity-25" style="font-size: 5rem;"></i>
        <h5 class="fw-bold text-dark mt-3">Kotak Masuk Kosong</h5>
        <p class="text-muted">Hasil konsultasi medis Anda belum tersedia.</p>
    </div>
<?php endif; ?>