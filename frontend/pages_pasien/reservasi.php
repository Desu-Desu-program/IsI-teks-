<?php
// 1. Amankan Sesi
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Pasang Gembok RBAC (Role-Based Access Control)
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "pasien") {
    echo "<script>
            alert('Akses Ditolak! Halaman ini khusus untuk Pasien terdaftar. Silakan login terlebih dahulu.');
            window.location.href = '../login.php';
          </script>";
    exit();
}

include '../koneksi.php'; // Wajib panggil database untuk tarik jadwal
include '../layouts/header.php'; 

$nama_pasien = $_SESSION['nama'];

// 3. TARIK DATA JADWAL DINAMIS DARI DATABASE
// Hanya memunculkan jadwal yang belum di-booking ('Tersedia') dan tanggalnya belum lewat
$query_jadwal = mysqli_query($koneksi, "
    SELECT j.id_jadwal, j.tanggal, j.jam_mulai, j.jam_selesai, a.nama_ahli_gizi 
    FROM jadwal_praktek j
    JOIN ahli_gizi a ON j.id_ahli_gizi = a.id_ahli_gizi
    WHERE j.status_jadwal = 'Tersedia' AND j.tanggal >= CURDATE()
    ORDER BY j.tanggal ASC, j.jam_mulai ASC
");
?>

<style>
    /* Desain CSS tetap sama persis seperti buatan Anda yang keren */
    .reservasi-hero { background: linear-gradient(135deg, var(--ice-blue, #e4f1f7) 0%, #ffffff 100%); padding: 50px 0 80px 0; border-bottom: 1px solid var(--platinum, #e5e7eb); }
    .info-card { background-color: var(--slate-blue, #324b5c); color: white; border-radius: 20px; padding: 40px; height: 100%; box-shadow: 0 10px 30px rgba(50, 75, 92, 0.15); }
    .info-card h4 { color: var(--glacier, #8ab4f8); font-weight: 700; }
    .form-reservasi-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 15px 40px rgba(0,0,0,0.06); border: 1px solid var(--platinum, #e5e7eb); margin-top: -60px; position: relative; z-index: 10; }
    .form-label-ncc { font-weight: 600; color: var(--slate-blue, #324b5c); font-size: 0.9rem; margin-bottom: 8px; }
    .form-control-ncc { border: 2px solid var(--platinum, #e5e7eb); border-radius: 12px; padding: 12px 15px; font-size: 0.95rem; transition: all 0.3s; background-color: #fcfdfe; }
    .form-control-ncc:focus { border-color: var(--turquoise, #447f98); box-shadow: 0 0 0 4px rgba(68, 127, 152, 0.1); background-color: white; }
    .btn-submit-reservasi { background-color: var(--turquoise, #447f98); color: white; border: none; border-radius: 12px; padding: 15px; font-weight: 700; font-size: 1.05rem; width: 100%; transition: 0.3s; }
    .btn-submit-reservasi:hover { background-color: var(--slate-blue, #324b5c); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(50, 75, 92, 0.2); }
    .step-indicator { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
    .step-circle { width: 40px; height: 40px; border-radius: 50%; background-color: var(--turquoise, #447f98); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; }
</style>

<section class="reservasi-hero">
    <div class="container text-center">
        <h2 class="fw-bold text-dark mb-3">Buat Janji Temu Konsultasi Gizi</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">
            Pilih jadwal yang sesuai dengan waktu luang Anda. Ahli gizi kami siap membantu merencanakan pola makan terbaik untuk kesehatan Anda.
        </p>
    </div>
</section>

<section class="mb-5 pb-5">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-lg-4 mb-4 mb-lg-0 z-index-2">
                <div class="info-card">
                    <i class="bi bi-calendar2-heart mb-3 d-block" style="font-size: 3rem; color: var(--glacier, #8ab4f8);"></i>
                    <h4>Informasi Layanan</h4>
                    <p class="opacity-75 mb-4 small">Layanan konsultasi gizi Tefa NCC Polije menyesuaikan dengan jadwal luang Ahli Gizi.</p>
                    
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-info-circle-fill text-warning me-2 mt-1"></i>
                            <span class="small opacity-75">Jadwal di samping terhubung langsung dengan ketersediaan di klinik.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="bi bi-shield-lock-fill text-success me-2 mt-1"></i>
                            <span class="small opacity-75">Sistem akan mengunci jadwal yang Anda pilih agar tidak direbut pasien lain.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="form-reservasi-card">
                    <div class="step-indicator">
                        <div class="step-circle">1</div>
                        <h5 class="fw-bold text-dark mb-0">Formulir Pendaftaran</h5>
                    </div>

                    <form action="proses_reservasi.php" method="POST">
                        <div class="row g-4">
                            
                            <div class="col-md-12">
                                <label class="form-label-ncc">Nama Lengkap Pasien</label>
                                <input type="text" class="form-control form-control-ncc bg-light" value="<?= htmlspecialchars($nama_pasien) ?>" readonly>
                            </div>

                            <div class="col-md-12">
                                <label for="id_jadwal" class="form-label-ncc">Pilih Jadwal & Sesi Tersedia <span class="text-danger">*</span></label>
                                <select class="form-select form-control-ncc" id="id_jadwal" name="id_jadwal" required>
                                    <option value="" selected disabled>-- Menampilkan Jadwal Kosong --</option>
                                    <?php 
                                    if(mysqli_num_rows($query_jadwal) > 0) {
                                        while($jadwal = mysqli_fetch_assoc($query_jadwal)) {
                                            $tgl_indo = date('d M Y', strtotime($jadwal['tanggal']));
                                            $jam_mulai = date('H:i', strtotime($jadwal['jam_mulai']));
                                            $jam_selesai = date('H:i', strtotime($jadwal['jam_selesai']));
                                            
                                            echo "<option value='{$jadwal['id_jadwal']}'>
                                                📅 {$tgl_indo} | 🕒 {$jam_mulai} - {$jam_selesai} (Oleh: {$jadwal['nama_ahli_gizi']})
                                            </option>";
                                        }
                                    } else {
                                        echo "<option value='' disabled>Maaf, belum ada jadwal yang tersedia saat ini.</option>";
                                    }
                                    ?>
                                </select>
                                <small class="text-muted" style="font-size: 0.75rem;">*Jadwal yang sudah dibooking pasien lain otomatis hilang dari daftar.</small>
                            </div>

                            <div class="col-md-12">
                                <label for="tujuan" class="form-label-ncc">Tujuan Konsultasi <span class="text-danger">*</span></label>
                                <select class="form-select form-control-ncc" id="tujuan" name="tujuan_konsultasi" required>
                                    <option value="" selected disabled>-- Pilih Tujuan Utama --</option>
                                    <option value="Penurunan Berat Badan">Penurunan Berat Badan (Diet)</option>
                                    <option value="Peningkatan Berat Badan">Peningkatan Berat Badan</option>
                                    <option value="Manajemen Penyakit">Manajemen Penyakit (Diabetes, Hipertensi, dll)</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="keluhan" class="form-label-ncc">Keluhan / Catatan Tambahan</label>
                                <textarea class="form-control form-control-ncc" id="keluhan" name="keluhan" rows="3" placeholder="Ceritakan keluhan spesifik yang Anda alami..."></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-submit-reservasi">
                                    <i class="bi bi-send-check me-2"></i> Ajukan Reservasi Sekarang
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>

<?php include '../layouts/footer.php'; ?>