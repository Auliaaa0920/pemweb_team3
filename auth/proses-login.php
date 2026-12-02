<?php
session_start();
include '../koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username' LIMIT 1");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password']) || $password === $data['password']) {
            session_regenerate_id(true);
            $_SESSION['login']    = true;
            $_SESSION['id_user']  = (int) $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = isset($data['role']) ? $data['role'] : 'user';

            if ($_SESSION['role'] === 'admin') {
                echo "<script>alert('Berhasil login sebagai Admin!'); window.location='../admin/dashboard.php';</script>";
            } else {
                echo "<script>alert('Berhasil login!'); window.location='../index.php';</script>";
            }
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.location='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>