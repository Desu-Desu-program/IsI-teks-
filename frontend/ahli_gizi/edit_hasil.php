<?php
/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : edit_hasil.php
 * DESCRIPTION  : Form perbaikan laporan Ahli Gizi sebelum divalidasi Admin.
 * ==========================================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../layouts/header_gizi.php';

// Ambil ID Ahli Gizi dari session
$id_gizi = $_SESSION['id_ahli_gizi'];

// 1. Ambil ID Hasil dari URL
$id_hasil = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

// 2. Tarik Data Lama
// Hanya bisa mengedit laporan miliknya sendiri (Keamanan)
$query_lama = mysqli_query($koneksi, "
    SELECT h.*, p.nama_lengkap 
    FROM hasil h 
    JOIN pasien p ON h.id_pasien = p.id_pasien 
    WHERE h.id_hasil = '$id_hasil' AND h.id_ahli_gizi = '$id_gizi'
");
$data = mysqli_fetch_assoc($query_lama);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan atau Anda tidak memiliki akses!'); window.location.href='riwayat_konsultasi.php';</script>";
    exit();
}

// 3. PROSES UPDATE
if (isset($_POST['btn_update'])) {
    $kesimpulan = mysqli_real_escape_string($koneksi, $_POST['kesimpulan']);
    $nama_file_db = $data['file_lampiran']; // Default pakai file lama jika tidak ada upload baru
    
    // FIX: Alamat folder tujuan diubah menjadi ../assets/ agar sama dengan input_hasil.php
    $folder_tujuan = "../assets/dokumen_hasil/";

    // Cek apakah ada file baru yang diunggah
    if (!empty($_FILES['dokumen']['name'])) {
        
        // Pastikan folder tersedia
        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0777, true);
        }

        // Persiapan upload file baru
        $file_tmp  = $_FILES['dokumen']['tmp_name'];
        $file_name = $_FILES['dokumen']['name'];
        $ekstensi  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Nama file baru agar unik
        $nama_file_baru = "NCC_EDIT_" . time() . "." . $ekstensi;

        // Pindahkan file ke folder
        if (move_uploaded_file($file_tmp, $folder_tujuan . $nama_file_baru)) {
            // Jika berhasil upload baru, hapus file lama di folder (Biar hemat penyimpanan)
            if (!empty($data['file_lampiran']) && file_exists($folder_tujuan . $data['file_lampiran'])) {
                unlink($folder_tujuan . $data['file_lampiran']);
            }
            // Update nama file untuk database
            $nama_file_db = $nama_file_baru;
        } else {
            echo "<script>alert('Gagal memindahkan file gambar baru. Cek izin folder Anda!');</script>";
        }
    }

    // Update Database
    $sql_update = "UPDATE hasil SET kesimpulan = '$kesimpulan', file_lampiran = '$nama_file_db' WHERE id_hasil = '$id_hasil'";
    
    if (mysqli_query($koneksi, $sql_update)) {
        echo "<script>alert('Data dan Rekomendasi Gizi berhasil diperbarui!'); window.location.href='riwayat_konsultasi.php';</script>";
    } else {
        echo "<script>alert('Gagal update database: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Edit Hasil Konsultasi</h5>
        <p class="text-muted small">Memperbaiki rekam medis pasien: <b><?= htmlspecialchars($data['nama_lengkap']); ?></b></p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">DIAGNOSA & REKOMENDASI GIZI</label>
                        <textarea name="kesimpulan" class="form-control rounded-4 p-3" rows="8" required><?= htmlspecialchars($data['kesimpulan']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">GANTI LAMPIRAN (GAMBAR/PDF)</label>
                        
                        <?php if (!empty($data['file_lampiran'])) : ?>
                            <div class="alert alert-info border-0 rounded-4 d-flex align-items-center small mb-3">
                                <i class="bi bi-file-earmark-image fs-4 me-3"></i>
                                <div>
                                    <strong>File yang tersimpan saat ini:</strong><br>
                                    <a href="../assets/dokumen_hasil/<?= $data['file_lampiran']; ?>" target="_blank" class="text-decoration-none fw-bold">
                                        <?= $data['file_lampiran']; ?> <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="file" name="dokumen" class="form-control rounded-3">
                        <div class="form-text mt-2 text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Pilih file baru <b>hanya</b> jika ingin mengganti lampiran. Kosongkan jika tidak ingin merubah file yang sudah ada.</div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-2">
                        <a href="riwayat_konsultasi.php" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm border">Batal</a>
                        <button type="submit" name="btn_update" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="p-4 bg-white rounded-4 shadow-sm border">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-success me-2"></i>Panduan Koreksi</h6>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Pastikan gambar/dokumen rekomendasi terlihat jelas.</li>
                    <li class="mb-2">Jika Anda mengunggah file baru, file lama pasien akan terhapus otomatis secara permanen.</li>
                    <li>Perubahan ini akan langsung terlihat di sistem Admin NCC untuk divalidasi ulang.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer_gizi.php'; ?>