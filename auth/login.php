<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Campus Lost &amp; Found</title>
    <link rel="stylesheet" href="login.css">
</head>
<body class="login-body">

    <div class="login-card">
        <div class="login-header">
            <h3 class="login-brand">
                <!-- [MASUKKAN GAMBAR/LOGO ANDA DI SINI: ganti src dengan path/nama file gambar Anda sendiri] -->
                <img src="logo.png" alt="Logo Campus L&F" class="login-brand-icon">
                <span>Campus L&amp;F</span>
            </h3>
            <p class="login-subtitle">Silakan masuk dengan akun Anda</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="login-alert login-alert-danger" role="alert">Username atau password salah!</div>
        <?php endif; ?>
        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="login-alert login-alert-success" role="alert">Registrasi berhasil! Silakan login.</div>
        <?php endif; ?>

        <form action="proses-login.php" method="POST" class="login-form" id="form-login">
            <div class="login-field">
                <label for="username" class="login-label">Username</label>
                <input type="text" id="username" name="username" class="login-input" placeholder="Masukkan username Anda..." required>
            </div>

            <div class="login-field">
                <label for="password" class="login-label">Kata Sandi</label>
                <input type="password" id="password" name="password" class="login-input" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login" class="login-btn">Masuk Akun</button>
        </form>

        <div class="login-footer">
            <p class="login-footer-text">Belum punya akun? <a href="register.php" class="login-link">Daftar Sekarang</a></p>
        </div>
    </div>

</body>
</html>