<?php
include '../koneksi.php';

if (isset($_POST['register'])) {
    $username         = mysqli_real_escape_string($conn, $_POST['username']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        header("Location: register.php?error=password_tidak_sama");
        exit;
    }

    $cek_user = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        header("Location: register.php?error=username_ada");
        exit;
    }

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user'; 

    $query = "INSERT INTO user (username, password, role) VALUES ('$username', '$password_hashed', '$role')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: login.php?status=sukses");
        exit;
    } else {
        header("Location: register.php?error=gagal");
        exit;
    }
} else {
    header("Location: register.php");
    exit;
}
?>