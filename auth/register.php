<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Campus Lost & Found</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>

    <div class="card-register">
        <div class="register-header">
            <h3>Registrasi Akun</h3>
            <p>Buat akun untuk melapor dan mencari barang</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                <?php 
                    if($_GET['error'] == 'password_tidak_sama') echo 'Konfirmasi password tidak cocok!';
                    else if($_GET['error'] == 'username_ada') echo 'Username sudah terdaftar, gunakan yang lain!';
                    else echo 'Registrasi gagal!';
                ?>
            </div>
        <?php endif; ?>

        <form action="proses-register.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Buat username unik..." required>
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Konfirmasi Kata Sandi</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi kata sandi..." required>
            </div>
            <button type="submit" name="register" class="btn-register">Daftar Akun</button>
        </form>

        <div class="register-footer">
            <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        </div>
    </div>

</body>
</html>