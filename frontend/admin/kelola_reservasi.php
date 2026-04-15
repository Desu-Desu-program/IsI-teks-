<?php
include '../layouts/header_admin.php'; 

// =========================================================
// 1. LOGIKA PROSES (ACC & TOLAK)
// =========================================================

// Proses ACC
if (isset($_GET['aksi']) && $_GET['aksi'] == 'acc') {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    mysqli_query($koneksi, "UPDATE reservasi_2 SET status = 'ACC' WHERE id_reservasi = '$id'");
    echo "<script>alert('Reservasi berhasil disetujui!'); window.location.href='kelola_reservasi.php';</script>";
}

// Proses TOLAK (Mengambil Alasan dari Modal)
if (isset($_POST['proses_tolak'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_reservasi']);
    $alasan = mysqli_real_escape_string($koneksi, $_POST['alasan_tolak']);
    
    mysqli_query($koneksi, "UPDATE reservasi_2 SET status = 'Ditolak', alasan_tolak = '$alasan' WHERE id_reservasi = '$id'");
    echo "<script>alert('Reservasi ditolak dengan alasan.'); window.location.href='kelola_reservasi.php';</script>";
}

// =========================================================
// 2. AMBIL DATA (ANTREAN & RIWAYAT)
// =========================================================
$query_pending = mysqli_query($koneksi, "SELECT r.*, p.nama_lengkap FROM reservasi_2 r JOIN pasien p ON r.id_pasien = p.id_pasien WHERE r.status = 'Menunggu Validasi' ORDER BY r.tanggal_reservasi ASC");
$query_history = mysqli_query($koneksi, "SELECT r.*, p.nama_lengkap FROM reservasi_2 r JOIN pasien p ON r.id_pasien = p.id_pasien WHERE r.status IN ('ACC', 'Ditolak') ORDER BY r.id_reservasi DESC LIMIT 10");
?>

<div class="container-fluid p-0">
    
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-envelope-exclamation me-2 text-primary"></i>Antrean Validasi Baru</h5>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small fw-bold">PASIEN</th>
                            <th class="py-3 text-muted small fw-bold">JADWAL</th>
                            <th class="py-3 text-muted small fw-bold">TUJUAN</th>
                            <th class="pe-4 py-3 text-muted small fw-bold text-center">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($query_pending) == 0): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted small">Tidak ada antrean baru saat ini.</td></tr>
                        <?php else: ?>
                            <?php while($row = mysqli_fetch_assoc($query_pending)): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><?= $row['nama_lengkap']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2 p-2 bg-light rounded-3 text-center" style="min-width: 50px;">
                                            <div class="small fw-bold text-primary"><?= date('M', strtotime($row['tanggal_reservasi'])); ?></div>
                                            <div class="fw-bold"><?= date('d', strtotime($row['tanggal_reservasi'])); ?></div>
                                        </div>
                                        <div class="small fw-bold text-muted"><?= $row['waktu_reservasi']; ?></div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-light btn-sm border rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_reservasi']; ?>">
                                        <i class="bi bi-eye me-1"></i> Lihat Keluhan
                                    </button>
                                </td>
                                <td class="pe-4 text-center">
                                    <a href="?aksi=acc&id=<?= $row['id_reservasi']; ?>" class="btn btn-success btn-sm rounded-pill px-3 fw-bold" onclick="return confirm('ACC reservasi ini?')">ACC</a>
                                    <button class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTolak<?= $row['id_reservasi']; ?>">Tolak</button>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalDetail<?= $row['id_reservasi']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="fw-bold mb-0">Keluhan Pasien</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="p-3 bg-light rounded-3 small text-dark border-start border-primary border-4">
                                                <?= nl2br(htmlspecialchars($row['keluhan'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modalTolak<?= $row['id_reservasi']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <form action="" method="POST">
                                            <div class="modal-header border-0 pb-0">
                                                <h6 class="fw-bold mb-0 text-danger">Berikan Alasan Penolakan</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id_reservasi" value="<?= $row['id_reservasi']; ?>">
                                                <textarea name="alasan_tolak" class="form-control rounded-3" rows="4" placeholder="Tulis alasan singkat..." required></textarea>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" name="proses_tolak" class="btn btn-danger w-100 rounded-pill fw-bold">Kirim & Tolak</button>
                                            </div>
                                        </form>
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

    <div class="mt-5">
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2 text-secondary"></i>Riwayat Validasi Terakhir</h5>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">PASIEN</th>
                        <th class="py-3 text-muted small fw-bold">STATUS</th>
                        <th class="pe-4 py-3 text-muted small fw-bold">CATATAN ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($his = mysqli_fetch_assoc($query_history)): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold small text-dark"><?= $his['nama_lengkap']; ?></div>
                            <div class="text-muted" style="font-size: 0.7rem;"><?= date('d/m/Y', strtotime($his['tanggal_reservasi'])); ?></div>
                        </td>
                        <td>
                            <?php if($his['status'] == 'ACC'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        <td class="pe-4 small text-muted italic">
                            <?= ($his['status'] == 'Ditolak') ? 'Alasan: '.$his['alasan_tolak'] : 'Jadwal telah dikonfirmasi.'; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include '../layouts/footer_admin.php'; ?>