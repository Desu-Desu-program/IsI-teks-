<?php
/**
 * ==========================================================================================
 * PROJECT      : NUTRITION CARE CENTER (NCC) POLITEKNIK NEGERI JEMBER
 * FILE         : chat_room.php (SISI PASIEN - FOLDER PAGES_PASIEN)
 * DESCRIPTION  : Ruang konsultasi interaktif pasien dengan Dietisien.
 * ==========================================================================================
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. KEAMANAN: Hanya pasien yang bisa akses
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || $_SESSION['role'] !== "pasien") {
    header("Location: ../login.php");
    exit();
}

include '../koneksi.php';
include '../layouts/header.php';

// Ambil data dari session agar tidak error "Undefined Variable"
$id_pasien = $_SESSION['id_pasien'];
$nama_pasien = $_SESSION['nama']; 

// 2. CEK DIETISIEN YANG DIPILIH
$id_aktif = isset($_GET['gizi']) ? mysqli_real_escape_string($koneksi, $_GET['gizi']) : null;

// 3. AMBIL DAFTAR SEMUA AHLI GIZI
$query_gizi = mysqli_query($koneksi, "SELECT id_ahli_gizi, nama_ahli_gizi FROM ahli_gizi ORDER BY nama_ahli_gizi ASC");
?>

<style>
    :root {
        --ncc-primary: #447f98;          
        --ncc-secondary: #324b5c;        
        --chat-bg: #f0f2f5;
    }

    body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; }

    /* Main Chat Container */
    .chat-wrapper {
        height: calc(100vh - 180px);
        background: white;
        border-radius: 24px;
        display: flex;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }

    /* Sidebar Styling */
    .chat-sidebar {
        width: 350px;
        background: white;
        border-right: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
    }

    .sidebar-header {
        padding: 25px;
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
    }

    .contact-list {
        flex: 1;
        overflow-y: auto;
    }

    .contact-item {
        padding: 18px 25px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f8fafc;
    }

    .contact-item:hover { background: #f8fafc; }
    
    .contact-item.active {
        background: rgba(68, 127, 152, 0.08);
        border-left: 5px solid var(--ncc-primary);
    }

    .avatar-circle {
        width: 50px; height: 50px; border-radius: 50%;
        background: var(--ncc-primary); color: white;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1.2rem; flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(68,127,152,0.2);
    }

    /* Main Chat Area */
    .chat-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: var(--chat-bg);
        background-image: url('https://www.transparenttextures.com/patterns/cubes.png'); 
    }

    .chat-header {
        padding: 15px 30px;
        background: white;
        display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02); z-index: 5;
    }

    .chat-messages {
        flex: 1; padding: 30px; overflow-y: auto;
        display: flex; flex-direction: column; gap: 10px;
    }

    /* Bubbles */
    .msg {
        max-width: 70%; padding: 12px 18px;
        font-size: 0.95rem; line-height: 1.5; position: relative;
    }

    .msg-in {
        align-self: flex-start; background: white; color: #334155;
        border-radius: 0 18px 18px 18px; box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }

    .msg-out {
        align-self: flex-end; background: var(--ncc-primary); color: white;
        border-radius: 18px 18px 0 18px; box-shadow: 0 4px 12px rgba(68,127,152,0.2);
    }

    .msg-time {
        font-size: 0.65rem; margin-top: 5px; display: block;
        opacity: 0.7; text-align: right;
    }

    /* Input Area */
    .chat-footer { padding: 20px 30px; background: white; border-top: 1px solid #e2e8f0; }

    .input-pill {
        background: #f0f2f5; border: none;
        padding: 12px 25px; border-radius: 30px; font-size: 0.95rem;
    }

    .btn-send {
        width: 48px; height: 48px; border-radius: 50%;
        background: var(--ncc-primary); color: white; border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s; box-shadow: 0 4px 10px rgba(68,127,152,0.3);
    }

    .btn-send:hover { transform: scale(1.1); background: var(--ncc-secondary); }

    .empty-chat {
        height: 100%; display: flex; flex-direction: column;
        align-items: center; justify-content: center; background: white;
        text-align: center; padding: 40px;
    }

    @media (max-width: 991px) {
        .chat-sidebar { width: 100px; }
        .sidebar-header, .contact-item .overflow-hidden { display: none; }
        .contact-item { justify-content: center; padding: 15px; }
    }
</style>

<div class="container mt-4">
    <div class="d-flex align-items-center mb-4">
        <a href="beranda.php" class="btn btn-white shadow-sm rounded-circle me-3 border">
            <i class="bi bi-chevron-left"></i>
        </a>
        <div>
            <h4 class="fw-bold text-dark mb-0">Ruang Konsultasi</h4>
            <p class="text-muted small mb-0">Konsultasi Privat bersama Ahli Gizi NCC</p>
        </div>
    </div>

    <div class="chat-wrapper">
        <div class="chat-sidebar">
            <div class="sidebar-header">
                <h6 class="fw-bold text-secondary mb-0">DIETISIEN</h6>
            </div>
            <div class="contact-list">
                <?php while($gizi = mysqli_fetch_assoc($query_gizi)): ?>
                    <a href="?gizi=<?= $gizi['id_ahli_gizi'] ?>" class="contact-item <?= ($id_aktif == $gizi['id_ahli_gizi']) ? 'active' : '' ?>">
                        <div class="avatar-circle">
                            <?= strtoupper(substr($gizi['nama_ahli_gizi'], 0, 1)) ?>
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-dark text-truncate"><?= htmlspecialchars($gizi['nama_ahli_gizi']) ?></div>
                            <small class="text-success fw-bold"><i class="bi bi-dot"></i> Tersedia</small>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="chat-main">
            <?php if($id_aktif): 
                $p_query = mysqli_query($koneksi, "SELECT nama_ahli_gizi FROM ahli_gizi WHERE id_ahli_gizi = '$id_aktif'");
                $p_data = mysqli_fetch_assoc($p_query);
            ?>
                <div class="chat-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle" style="width: 40px; height: 40px; font-size: 1rem;">
                            <?= strtoupper(substr($p_data['nama_ahli_gizi'], 0, 1)) ?>
                        </div>
                        <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($p_data['nama_ahli_gizi']) ?></h6>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Enkripsi End-to-End</span>
                </div>

                <div class="chat-messages" id="chatBox">
                    <?php
                    $chat_query = mysqli_query($koneksi, "
                        SELECT * FROM pesan 
                        WHERE (id_pengirim = '$id_pasien' AND id_penerima = '$id_aktif') 
                        OR (id_pengirim = '$id_aktif' AND id_penerima = '$id_pasien')
                        ORDER BY waktu_kirim ASC
                    ");
                    
                    if(mysqli_num_rows($chat_query) == 0): ?>
                        <div class="text-center my-4 opacity-50">
                            <p class="small">Belum ada percakapan. Sapa Dietisien Anda untuk memulai.</p>
                        </div>
                    <?php endif;

                    while($chat = mysqli_fetch_assoc($chat_query)):
                        $is_me = ($chat['role_pengirim'] == 'pasien');
                    ?>
                        <div class="msg <?= $is_me ? 'msg-out' : 'msg-in' ?>">
                            <?= nl2br(htmlspecialchars($chat['isi_pesan'])) ?>
                            <span class="msg-time"><?= date('H:i', strtotime($chat['waktu_kirim'])) ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>

                <div class="chat-footer">
                    <form action="../kirim_pesan.php" method="POST" class="d-flex gap-3 align-items-center">
                        <input type="hidden" name="id_penerima" value="<?= $id_aktif ?>">
                        <input type="hidden" name="role_pengirim" value="pasien">
                        
                        <input type="hidden" name="kembali_ke" value="pages_pasien/chat_room.php?gizi=<?= $id_aktif ?>">
                        
                        <input type="text" name="isi_pesan" class="form-control input-pill shadow-none" placeholder="Tulis pesan untuk Dietisien..." required autocomplete="off">
                        <button type="submit" class="btn-send">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>

            <?php else: ?>
                <div class="empty-chat">
                    <div class="bg-primary bg-opacity-10 p-5 rounded-circle mb-4">
                        <i class="bi bi-chat-dots-fill text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Halo, <?= htmlspecialchars(explode(' ', $nama_pasien)[0]); ?>!</h4>
                    <p class="text-muted mx-auto" style="max-width: 400px;">
                        Silakan pilih salah satu Dietisien profesional kami di sisi kiri untuk memulai sesi konsultasi gizi secara privat.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Auto Scroll ke bawah
    const chatBox = document.getElementById("chatBox");
    if(chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>

<?php include '../layouts/footer.php'; ?>