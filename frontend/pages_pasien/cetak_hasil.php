<?php 
session_start();
include '../koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    echo "Akses ditolak. Silakan login terlebih dahulu.";
    exit();
}

$id_user = $_SESSION['id_pasien'];
$id_hasil = isset($_GET['id_hasil']) ? mysqli_real_escape_string($koneksi, $_GET['id_hasil']) : 0;

// JOIN 3 Tabel untuk mengambil data super lengkap
$query = mysqli_query($koneksi, "
    SELECT h.*, r.ahli_gizi, r.tanggal_reservasi, p.nama_pasien, p.jenis_kelamin, p.berat_badan, p.tinggi_badan, p.bmi 
    FROM hasil_konsultasi h 
    JOIN reservasi_2 r ON h.reservasi_id = r.id_reservasi 
    JOIN pasien p ON r.id_pasien = p.id_pasien
    WHERE h.id = '$id_hasil' AND r.id_pasien = '$id_user'
");

$data = mysqli_fetch_assoc($query);

if(!$data) {
    echo "Data rekam medis tidak ditemukan atau bukan milik Anda.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Hasil Konsultasi - <?= $data['nama_pasien'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; background-color: #525659; }
        .kertas-a4 {
            background-color: white; width: 210mm; min-height: 297mm;
            margin: 20px auto; padding: 20mm; box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }
        .header-kop { border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .logo-text { font-size: 24px; font-weight: bold; margin-bottom: 0; letter-spacing: 1px; }
        .sub-logo-text { font-size: 14px; margin-bottom: 0; }
        .judul-dokumen { text-align: center; font-weight: bold; font-size: 18px; text-decoration: underline; margin-bottom: 20px; }
        .table-info td { padding: 6px; font-size: 14px; border: none; }
        .section-title { font-weight: bold; font-size: 14px; margin-top: 20px; text-transform: uppercase; background-color: #e9ecef; padding: 5px 10px; border: 1px solid #000; }
        .content-box { border: 1px solid #000; padding: 15px; font-size: 14px; min-height: 100px; text-align: justify; }
        .kalori-box { border: 2px dashed #000; padding: 15px; text-align: center; font-weight: bold; font-size: 18px; margin-top: 20px; background-color: #f8f9fa; }
        .ttd-box { text-align: right; margin-top: 50px; font-size: 14px; }
        
        @media print {
            body { background-color: white; }
            .kertas-a4 { margin: 0; padding: 0; box-shadow: none; width: auto; height: auto; }
            .d-print-none { display: none !important; }
        }
    </style>
</head>
<body>

<div class="text-center mt-4 mb-2 d-print-none">
    <button onclick="window.print()" class="btn btn-primary shadow fw-bold rounded-pill px-4">
        Cetak / Simpan sebagai PDF
    </button>
    <button onclick="window.close()" class="btn btn-outline-light shadow ms-2 rounded-pill px-4">
        Tutup Tab
    </button>
</div>

<div class="kertas-a4">
    <div class="header-kop text-center">
        <h1 class="logo-text">NUTRITION CARE CENTER (NCC)</h1>
        <p class="sub-logo-text">Klinik Gizi Terpadu Politeknik Negeri Jember<br>Jl. Mastrip PO. BOX 164, Jember, Jawa Timur</p>
    </div>

    <div class="judul-dokumen">HASIL KONSULTASI & REKAM MEDIS GIZI</div>

    <table class="table table-info mb-4 align-middle">
        <tr>
            <td width="20%"><strong>No. Reservasi</strong></td>
            <td width="2%">:</td>
            <td width="38%">NCC-<?= str_pad($data['reservasi_id'], 4, '0', STR_PAD_LEFT) ?></td>
            
            <td width="20%"><strong>Tanggal Periksa</strong></td>
            <td width="2%">:</td>
            <td width="18%"><?= date('d F Y', strtotime($data['tanggal_reservasi'])) ?></td>
        </tr>
        <tr>
            <td><strong>Nama Pasien</strong></td>
            <td>:</td>
            <td><?= strtoupper($data['nama_pasien']) ?></td>
            
            <td><strong>Ahli Gizi</strong></td>
            <td>:</td>
            <td><?= $data['ahli_gizi'] ?></td>
        </tr>
        <tr>
            <td><strong>Jenis Kelamin</strong></td>
            <td>:</td>
            <td><?= $data['jenis_kelamin'] ?: '-' ?></td>
            
            <td><strong>Berat / Tinggi</strong></td>
            <td>:</td>
            <td><?= $data['berat_badan'] ?: '0' ?> Kg / <?= $data['tinggi_badan'] ?: '0' ?> cm</td>
        </tr>
        <tr>
            <td><strong>Skor IMT (BMI)</strong></td>
            <td>:</td>
            <td colspan="4"><strong><?= $data['bmi'] ?: '0.0' ?></strong></td>
        </tr>
    </table>

    <div class="section-title">A. Diagnosa Gizi Terkini</div>
    <div class="content-box">
        <?= nl2br($data['diagnosa_gizi']) ?>
    </div>

    <div class="section-title">B. Saran & Intervensi (Panduan Diet)</div>
    <div class="content-box">
        <?= nl2br($data['saran_intervensi']) ?>
    </div>

    <div class="kalori-box">
        TARGET KEBUTUHAN ENERGI HARIAN: <br>
        <span style="font-size: 36px; color: #d32f2f;"><?= $data['kebutuhan_kalori'] ?> Kkal</span> / Hari
    </div>

    <div class="ttd-box">
        <p>Jember, <?= date('d F Y') ?><br>Ahli Gizi Pemeriksa,</p>
        <br><br><br>
        <p><strong><u><?= $data['ahli_gizi'] ?></u></strong></p>
    </div>
</div>

<script>
    window.onload = function() { window.print(); }
</script>

</body>
</html>