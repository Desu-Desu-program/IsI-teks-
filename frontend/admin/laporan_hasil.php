<?php
include '../layouts/header_admin.php'; 

// =========================================================
// 1. LOGIKA KIRIM LAPORAN (ADMIN KE PASIEN)
// =========================================================
if (isset($_GET['kirim_ke_pasien'])) {
    $id_hasil = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Admin mengubah status menjadi 'Terkirim' agar muncul di inbox pasien
    $query_update = mysqli_query($koneksi, "UPDATE hasil SET status_laporan = 'Terkirim' WHERE id_hasil = '$id_hasil'");
    
    if ($query_update) {
        echo "<script>alert('Laporan resmi telah dikirim ke pasien!'); window.location.href='laporan_hasil.php';</script>";
    }
}

// =========================================================
// 2. TARIK DATA LAPORAN (DIPERBARUI DENGAN JOIN RESERVASI)
// =========================================================
// Menambahkan LEFT JOIN ke reservasi_2 agar admin tahu ini laporan sesi tanggal berapa
$query_laporan = mysqli_query($koneksi, "
    SELECT h.*, p.nama_lengkap as nama_pasien, a.nama_ahli_gizi, r.tanggal_reservasi 
    FROM hasil h
    JOIN pasien p ON h.id_pasien = p.id_pasien
    JOIN ahli_gizi a ON h.id_ahli_gizi = a.id_ahli_gizi
    LEFT JOIN reservasi_2 r ON h.id_reservasi = r.id_reservasi
    ORDER BY h.status_laporan ASC, h.id_hasil DESC
");
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Validasi & Pengiriman Hasil Gizi</h5>
        <p class="text-muted small mb-0">Tinjau laporan dan lampiran dari Ahli Gizi sebelum diteruskan kepada pasien.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">ID & DIBUAT PADA</th>
                        <th class="py-3 text-muted small fw-bold">PASIEN & SESI</th>
                        <th class="py-3 text-muted small fw-bold text-center">DETAIL LAPORAN</th>
                        <th class="py-3 text-muted small fw-bold text-center">STATUS DISTRIBUSI</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-center">AKSI ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query_laporan) == 0) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted small">
                                <i class="bi bi-folder-x d-block fs-1 opacity-25 mb-2"></i>
                                Belum ada laporan masuk dari Ahli Gizi.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php while ($row = mysqli_fetch_assoc($query_laporan)) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">#H-<?= $row['id_hasil']; ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= isset($row['tanggal_update']) ? date('d/m/Y', strtotime($row['tanggal_update'])) : 'Baru'; ?>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small text-dark"><?= htmlspecialchars($row['nama_pasien']); ?></div>
                                <div class="text-primary" style="font-size: 0.75rem;">Dietisien: <?= htmlspecialchars($row['nama_ahli_gizi']); ?></div>
                                
                                <?php if (!empty($row['tanggal_reservasi'])) : ?>
                                    <div class="text-success mt-1 fw-bold" style="font-size: 0.7rem; background: #e4f1f7; display: inline-block; padding: 2px 8px; border-radius: 4px;">
                                        <i class="bi bi-calendar2-check me-1"></i>Sesi: <?= date('d M Y', strtotime($row['tanggal_reservasi'])); ?>
                                    </div>
                                <?php else : ?>
                                    <div class="text-danger mt-1 fw-bold" style="font-size: 0.7rem; background: #fce8e6; display: inline-block; padding: 2px 8px; border-radius: 4px;">
                                        <i class="bi bi-exclamation-circle me-1"></i>Sesi Lama (Tidak Terhubung)
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-pill border px-3 fw-bold text-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_hasil']; ?>">
                                    <i class="bi bi-file-earmark-medical text-primary me-1"></i> Buka Detail
                                    <?php if(!empty($row['file_lampiran'])): ?>
                                        <i class="bi bi-paperclip text-danger ms-1" title="Terdapat Lampiran File"></i>
                                    <?php endif; ?>
                                </button>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status_laporan'] == 'Terkirim') : ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small">
                                        <i class="bi bi-check-all me-1"></i> Sudah di Pasien
                                    </span>
                                <?php else : ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill small text-dark">
                                        <i class="bi bi-envelope-exclamation me-1"></i> Siap Kirim
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-center">
                                <?php if ($row['status_laporan'] != 'Terkirim') : ?>
                                    <a href="?kirim_ke_pasien=true&id=<?= $row['id_hasil']; ?>" 
                                       class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm" 
                                       onclick="return confirm('Apakah Anda yakin data sudah benar dan siap dikirim ke pasien?')">
                                        <i class="bi bi-send me-1"></i> Kirim Sekarang
                                    </a>
                                <?php else : ?>
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" disabled><i class="bi bi-check2"></i> Terkirim</button>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalDetail<?= $row['id_hasil']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 rounded-4 shadow-lg">
                                    <div class="modal-header border-0 pb-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded-circle text-primary"><i class="bi bi-clipboard2-pulse fs-5"></i></div>
                                            <h6 class="fw-bold mb-0 text-dark">Tinjauan Hasil Konsultasi</h6>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        
                                        <h6 class="text-primary fw-bold mb-2 small text-uppercase">Kesimpulan Dietisien:</h6>
                                        <div class="p-3 bg-light rounded-4 mb-4 border-start border-primary border-4">
                                            <p class="mb-0 text-dark small" style="line-height: 1.6; white-space: pre-wrap;"><?= htmlspecialchars($row['kesimpulan']); ?></p>
                                        </div>

                                        <h6 class="text-primary fw-bold mb-2 small text-uppercase">Dokumen Lampiran:</h6>
                                        <?php if (!empty($row['file_lampiran'])) : 
                                            $file_path = "../assets/dokumen_hasil/" . $row['file_lampiran'];
                                            $ext = strtolower(pathinfo($row['file_lampiran'], PATHINFO_EXTENSION));
                                        ?>
                                            <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) : ?>
                                                <div class="text-center bg-light p-2 rounded-4 border">
                                                    <img src="<?= $file_path ?>" class="img-fluid rounded-3" alt="Lampiran Gizi" style="max-height: 350px; object-fit: contain;">
                                                </div>
                                                <div class="text-center mt-3">
                                                    <a href="<?= $file_path ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill fw-bold px-4">
                                                        <i class="bi bi-arrows-fullscreen me-1"></i> Buka Ukuran Penuh
                                                    </a>
                                                </div>
                                            <?php else : ?>
                                                <div class="p-4 bg-light rounded-4 border text-center">
                                                    <i class="bi bi-file-earmark-pdf-fill text-danger mb-2" style="font-size: 3rem;"></i>
                                                    <p class="mb-3 fw-bold text-dark small"><?= htmlspecialchars($row['file_lampiran']) ?></p>
                                                    <a href="<?= $file_path ?>" target="_blank" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                                        <i class="bi bi-download me-1"></i> Unduh / Buka Dokumen
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <div class="text-center p-4 border border-dashed rounded-4 bg-light text-muted small">
                                                <i class="bi bi-file-earmark-x fs-2 d-block mb-2 opacity-50"></i>
                                                Ahli Gizi tidak menyertakan dokumen lampiran pada sesi ini.
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                    <div class="modal-footer border-0 bg-light rounded-bottom-4 py-3">
                                        <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup Pratinjau</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../layouts/footer_admin.php'; ?>