<?php
include '../layouts/header_admin.php'; 

// =========================================================
// 1. LOGIKA TAMBAH JADWAL
// =========================================================
if (isset($_POST['btn_tambah'])) {
    $id_gizi = mysqli_real_escape_string($koneksi, $_POST['id_ahli_gizi']);
    $tgl     = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $mulai   = mysqli_real_escape_string($koneksi, $_POST['jam_mulai']);
    $selesai = mysqli_real_escape_string($koneksi, $_POST['jam_selesai']);
    
    // Otomatis deteksi hari berdasarkan tanggal
    $hari_indo = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];
    $hari_eng = date('l', strtotime($tgl));
    $hari = $hari_indo[$hari_eng];

    $query_ins = "INSERT INTO jadwal_praktek (id_ahli_gizi, hari, tanggal, jam_mulai, jam_selesai, status_jadwal) 
                  VALUES ('$id_gizi', '$hari', '$tgl', '$mulai', '$selesai', 'Tersedia')";
    
    if (mysqli_query($koneksi, $query_ins)) {
        echo "<script>alert('Jadwal berhasil ditambahkan!'); window.location.href='kelola_jadwal.php';</script>";
    }
}

// =========================================================
// 2. LOGIKA HAPUS JADWAL
// =========================================================
if (isset($_GET['hapus'])) {
    $id_h = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM jadwal_praktek WHERE id_jadwal = '$id_h'");
    echo "<script>alert('Jadwal dihapus.'); window.location.href='kelola_jadwal.php';</script>";
}

// =========================================================
// 3. TARIK DATA (JOIN DENGAN TABEL AHLI GIZI)
// =========================================================
$query_tampil = mysqli_query($koneksi, "
    SELECT j.*, a.nama_ahli_gizi 
    FROM jadwal_praktek j
    JOIN ahli_gizi a ON j.id_ahli_gizi = a.id_ahli_gizi
    ORDER BY j.tanggal ASC, j.jam_mulai ASC
");

// Ambil daftar ahli gizi untuk dropdown di modal
$list_gizi = mysqli_query($koneksi, "SELECT id_ahli_gizi, nama_ahli_gizi FROM ahli_gizi");
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold text-dark mb-1">Pengaturan Jadwal Praktek</h5>
            <p class="text-muted small mb-0">Kelola ketersediaan waktu konsultasi Dietisien NCC.</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
            <i class="bi bi-calendar-plus me-2"></i>Tambah Slot Baru
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small fw-bold">DIETISIEN</th>
                        <th class="py-3 text-muted small fw-bold">HARI / TANGGAL</th>
                        <th class="py-3 text-muted small fw-bold">JAM OPERASIONAL</th>
                        <th class="py-3 text-muted small fw-bold text-center">STATUS</th>
                        <th class="pe-4 py-3 text-muted small fw-bold text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query_tampil) == 0) : ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada jadwal. Klik tombol tambah untuk memulai.</td></tr>
                    <?php else : ?>
                        <?php while ($row = mysqli_fetch_assoc($query_tampil)) : ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_ahli_gizi']); ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">ID Petugas: #<?= $row['id_ahli_gizi']; ?></div>
                            </td>
                            <td>
                                <div class="fw-bold"><?= $row['hari']; ?></div>
                                <div class="small text-muted"><?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border px-3 py-2 rounded-pill">
                                    <i class="bi bi-clock me-1"></i> <?= substr($row['jam_mulai'], 0, 5); ?> - <?= substr($row['jam_selesai'], 0, 5); ?> WIB
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($row['status_jadwal'] == 'Tersedia'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill">Penuh</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="?hapus=<?= $row['id_jadwal']; ?>" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Hapus jadwal ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Buat Jadwal Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Dietisien</label>
                        <select name="id_ahli_gizi" class="form-select rounded-3" required>
                            <option value="">-- Pilih Nama Ahli Gizi --</option>
                            <?php while($g = mysqli_fetch_assoc($list_gizi)): ?>
                                <option value="<?= $g['id_ahli_gizi']; ?>"><?= $g['nama_ahli_gizi']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tanggal Praktek</label>
                        <input type="date" name="tanggal" class="form-control rounded-3" required min="<?= date('Y-m-d'); ?>">
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" class="form-control rounded-3" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" name="btn_tambah" class="btn btn-primary w-100 rounded-pill fw-bold py-2">Simpan ke Sistem</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../layouts/footer_admin.php'; ?>