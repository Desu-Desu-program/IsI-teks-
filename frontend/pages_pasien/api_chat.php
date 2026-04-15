<?php
session_start();
include '../koneksi.php';
date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['id_pasien'])) exit;

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id_konsultasi = isset($_GET['id_konsultasi']) ? (int)$_GET['id_konsultasi'] : 1;

// PROSES AMBIL PESAN (Dijalankan otomatis tiap 2 detik oleh AJAX)
if ($action == 'ambil') {
    $query = mysqli_query($koneksi, "SELECT * FROM pesan_konsultasi WHERE id_konsultasi='$id_konsultasi' ORDER BY waktu ASC");
    $html = '';
    
    // Pesan Sistem (Tanggal Hari Ini)
    $html .= '<div class="chat-system-msg"><span><i class="bi bi-shield-lock me-1"></i> Sesi konsultasi dienkripsi.</span></div>';
    $html .= '<div class="chat-system-msg mt-1 mb-3"><span>Hari ini</span></div>';

    while ($r = mysqli_fetch_assoc($query)) {
        $waktu = date('H:i', strtotime($r['waktu']));
        
        if ($r['pengirim'] == 'ahli_gizi') {
            // Balon Kiri (Ahli Gizi)
            $html .= '<div class="chat-msg-row msg-left">
                        <div class="chat-bubble">'.$r['pesan'].'<span class="chat-time">'.$waktu.'</span></div>
                      </div>';
        } else {
            // Balon Kanan (Pasien)
            $html .= '<div class="chat-msg-row msg-right">
                        <div class="chat-bubble">'.$r['pesan'].'<span class="chat-time">'.$waktu.' <i class="bi bi-check2-all ms-1 text-white"></i></span></div>
                      </div>';
        }
    }
    echo $html;
}

// PROSES KIRIM PESAN
if ($action == 'kirim') {
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);
    if (!empty($pesan)) {
        mysqli_query($koneksi, "INSERT INTO pesan_konsultasi (id_konsultasi, pengirim, pesan, waktu) VALUES ('$id_konsultasi', 'pasien', '$pesan', NOW())");
    }
}
?>