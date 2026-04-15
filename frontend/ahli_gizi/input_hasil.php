<?php
/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : input_hasil.php
 * PATH ASSETS  : ../assets/dokumen_hasil/
 * ==========================================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../layouts/header_gizi.php'; 

// Ambil ID Ahli Gizi yang sedang login
$id_gizi = $_SESSION['id_ahli_gizi'];

// 1. Ambil Parameter dari URL
$id_res = isset($_GET['id_res']) ? mysqli_real_escape_string($koneksi, $_GET['id_res']) : '';
$id_pasien = isset($_GET['id_pasien']) ? mysqli_real_escape_string($koneksi, $_GET['id_pasien']) : '';

// Validasi jika ID tidak ada
if (empty($id_res) || empty($id_pasien)) {
    echo "<script>alert('Data pasien tidak ditemukan!'); window.location.href='jadwal_konsultasi.php';</script>";
    exit();
}

// 2. Tarik Data Pasien untuk Konfirmasi
$query_p = mysqli_query($koneksi, "SELECT nama_lengkap FROM pasien WHERE id_pasien = '$id_pasien'");
$pasien = mysqli_fetch_assoc($query_p);

// 3. PROSES SIMPAN DATA
if (isset($_POST['btn_simpan'])) {
    $kesimpulan = mysqli_real_escape_string($koneksi, $_POST['kesimpulan']);
    $nama_file_db = "";

    // Folder tujuan: ncc/frontend/assets/dokumen_hasil/
    $folder_tujuan = "../assets/dokumen_hasil/";

    // Cek apakah folder ada, jika tidak maka buat
    if (!is_dir($folder_tujuan)) {
        mkdir($folder_tujuan, 0777, true);
    }

    // Logika Upload File
    if (!empty($_FILES['dokumen']['name'])) {
        $file_name = $_FILES['dokumen']['name'];
        $file_tmp  = $_FILES['dokumen']['tmp_name'];
        $ext       = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Penamaan file unik
        $nama_file_db = "NCC_" . $id_pasien . "_" . time() . "." . $ext;

        // Pindahkan file
        move_uploaded_file($file_tmp, $folder_tujuan . $nama_file_db);
    }

    // ==============================================================
    // FIX: Tambahkan id_reservasi ke dalam query INSERT
    // ==============================================================
    $query_ins = "INSERT INTO hasil (id_pasien, id_ahli_gizi, id_reservasi, kesimpulan, file_lampiran, status_laporan) 
                  VALUES ('$id_pasien', '$id_gizi', '$id_res', '$kesimpulan', '$nama_file_db', 'Draft')";
    
    if (mysqli_query($koneksi, $query_ins)) {
        // Update status reservasi menjadi 'Selesai' agar hilang dari antrean aktif
        mysqli_query($koneksi, "UPDATE reservasi_2 SET status = 'Selesai' WHERE id_reservasi = '$id_res'");
        
        echo "<script>alert('Hasil konsultasi berhasil disimpan!'); window.location.href='dashboard.php';</script>";
    } else {
        // Tampilkan pesan error spesifik jika database gagal menyimpan
        $error_msg = mysqli_error($koneksi);
        echo "<script>alert('Gagal menyimpan data ke database. Error: $error_msg');</script>";
    }
}
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h5 class="fw-bold text-dark mb-1">Input Hasil Konsultasi</h5>
        <p class="text-muted small mb-0">Catat diagnosa dan rekomendasi diet untuk pasien di bawah ini.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-4 p-3 bg-light rounded-4 d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <p class="text-muted small mb-0">Pasien:</p>
                            <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($pasien['nama_lengkap']); ?></h6>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Kesimpulan & Saran Gizi</label>
                        <textarea name="kesimpulan" class="form-control rounded-4 p-3" rows="8" 
                                  placeholder="Tuliskan saran gizi dan rekomendasi menu..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Unggah Lampiran (Gambar/PDF)</label>
                        <input type="file" name="dokumen" class="form-control rounded-3">
                        <small class="text-muted mt-2 d-block">Maksimal 5MB. Format: JPG, PNG, PDF.</small>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <a href="jadwal_konsultasi.php" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                        <button type="submit" name="btn_simpan" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                            Simpan & Kirim
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-info bg-opacity-10 border border-info border-opacity-25">
                <h6 class="fw-bold text-info mb-3"><i class="bi bi-info-circle me-2"></i>Instruksi</h6>
                <ul class="small text-dark ps-3 mb-0">
                    <li class="mb-2">Pastikan diagnosa sudah sesuai dengan kondisi pasien.</li>
                    <li class="mb-2">Lampiran bersifat opsional (bisa dikosongkan).</li>
                    <li>Setelah disimpan, data akan masuk ke dashboard Admin untuk divalidasi.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../layouts/footer_gizi.php'; ?>