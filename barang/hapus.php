<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../koneksi.php';

$is_admin = (($_SESSION['role'] ?? '') === 'admin');
$id_user_login = (int) ($_SESSION['id_user'] ?? 0);
$redirect_sukses = $is_admin ? "../admin/dashboard.php" : "../index.php";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($id <= 0 || (!$is_admin && $id_user_login <= 0)) {
        header("Location: " . ($is_admin ? "../admin/dashboard.php" : "../index.php"));
        exit;
    }

    // Cek apakah laporan ada
    $cek_barang = mysqli_query($conn, "SELECT id_user FROM barang WHERE id_barang = '$id' LIMIT 1");
    $data_barang = mysqli_fetch_assoc($cek_barang);

    if (!$data_barang) {
        header("Location: " . ($is_admin ? "../admin/dashboard.php" : "../index.php"));
        exit;
    }

    // Admin boleh menghapus laporan milik siapa pun; user biasa hanya laporannya sendiri
    if (!$is_admin && (int) $data_barang['id_user'] !== $id_user_login) {
        echo "<script>alert('Akses ditolak! Anda hanya bisa menghapus laporan yang Anda unggah sendiri.'); window.location='../index.php';</script>";
        exit;
    }

    // Ambil semua file media (foto/video) yang terhubung ke barang ini
    $get_media = mysqli_query($conn, "SELECT nama_file FROM media_barang WHERE id_barang = '$id'");
    if ($get_media) {
        while ($row = mysqli_fetch_assoc($get_media)) {
            $nama_file = basename($row['nama_file']);
            $path_file = __DIR__ . "/../uploads/" . $nama_file;

            if ($nama_file !== '' && is_file($path_file)) {
                unlink($path_file);
            }
        }
    }

    // Hapus baris media_barang lalu hapus data barang
    mysqli_query($conn, "DELETE FROM media_barang WHERE id_barang = '$id'");

    if ($is_admin) {
        $query = "DELETE FROM barang WHERE id_barang = '$id'";
    } else {
        $query = "DELETE FROM barang WHERE id_barang = '$id' AND id_user = '$id_user_login'";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: " . $redirect_sukses);
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("Location: " . ($is_admin ? "../admin/dashboard.php" : "../index.php"));
    exit;
}
?>