<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi - NCC Polije</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #e4f1f7; height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .reset-box { background: white; border-radius: 20px; box-shadow: 0 15px 35px rgba(50, 75, 92, 0.1); padding: 40px; width: 450px; max-width: 90%; }
        .btn-auth { background-color: #447f98; color: white; padding: 12px; border-radius: 10px; font-weight: 600; width: 100%; border: none; transition: 0.3s; }
        .btn-auth:hover { background-color: #324b5c; }
    </style>
</head>
<body>

<div class="reset-box">
    <div class="text-center mb-4">
        <i class="bi bi-shield-lock text-primary" style="font-size: 3rem; color: #447f98 !important;"></i>
        <h4 class="fw-bold mt-2">Pemulihan Akun</h4>
        <p class="text-muted small">Masukkan email terdaftar Anda dan buat kata sandi baru minimal 8 karakter.</p>
    </div>

    <form action="proses_lupa_sandi.php" method="POST">
        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control" id="resetEmail" placeholder="name@example.com" required>
            <label for="resetEmail">Email Akun Anda</label>
        </div>
        
        <div class="form-floating mb-3">
            <input type="password" name="password_baru" class="form-control" id="resetPass" placeholder="Sandi Baru" required minlength="8">
            <label for="resetPass">Kata Sandi Baru</label>
        </div>

        <div class="form-floating mb-4">
            <input type="password" name="konfirmasi_pass" class="form-control" id="resetPassConf" placeholder="Konfirmasi" required minlength="8">
            <label for="resetPassConf">Konfirmasi Sandi Baru</label>
        </div>

        <button type="submit" class="btn-auth mb-3">Reset Kata Sandi</button>
        
        <div class="text-center">
            <a href="login.php" class="text-decoration-none small" style="color: #447f98; font-weight: 600;">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
            </a>
        </div>
    </form>
</div>

</body>
</html>