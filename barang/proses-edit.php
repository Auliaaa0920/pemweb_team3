<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

function hapusLaporanDanMedia(mysqli $conn, int $id_barang): void
{
    $get_media = mysqli_query($conn, "SELECT nama_file FROM media_barang WHERE id_barang = '$id_barang'");
    if ($get_media) {
        while ($row = mysqli_fetch_assoc($get_media)) {
            $nama_file = basename((string) ($row['nama_file'] ?? ''));
            $path_file = __DIR__ . "/../uploads/" . $nama_file;
            if ($nama_file !== '' && is_file($path_file)) {
                unlink($path_file);
            }
        }
    }

    mysqli_query($conn, "DELETE FROM media_barang WHERE id_barang = '$id_barang'");
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang = '$id_barang'");
}

if (isset($_POST['update'])) {
    $id_barang   = (int) ($_POST['id_barang'] ?? 0);
    $nama_barang = mysqli_real_escape_string($conn, trim((string) ($_POST['nama_barang'] ?? '')));
    $status      = mysqli_real_escape_string($conn, trim((string) ($_POST['status'] ?? '')));
    $id_status   = (int) ($_POST['id_status'] ?? 0);
    $id_kategori = (int) ($_POST['id_kategori'] ?? 0);
    $lokasi      = mysqli_real_escape_string($conn, trim((string) ($_POST['lokasi'] ?? '')));
    $kontak_wa   = mysqli_real_escape_string($conn, trim((string) ($_POST['kontak_wa'] ?? '')));
    $deskripsi   = mysqli_real_escape_string($conn, trim((string) ($_POST['deskripsi'] ?? '')));

    $is_admin = (($_SESSION['role'] ?? '') === 'admin');
    $id_user_login = (int) ($_SESSION['id_user'] ?? 0);
    $redirect_tujuan = $is_admin ? "../admin/dashboard.php" : "../index.php";

    if ($id_barang <= 0) {
        header("Location: " . $redirect_tujuan);
        exit;
    }

    // Cek data barang dan hak akses (admin boleh edit semua, user biasa hanya miliknya)
    $cek = mysqli_query($conn, "SELECT id_user FROM barang WHERE id_barang = '$id_barang' LIMIT 1");
    $data_barang = mysqli_fetch_assoc($cek);

    if (!$data_barang) {
        header("Location: " . $redirect_tujuan);
        exit;
    }

    if (!$is_admin && (int) $data_barang['id_user'] !== $id_user_login) {
        echo "<script>alert('Akses ditolak! Anda hanya bisa mengedit laporan yang Anda unggah sendiri.'); window.location='../index.php';</script>";
        exit;
    }

    // Validasi status barang di tabel status_barang
    $cek_status  = mysqli_query($conn, "SELECT nama_status FROM status_barang WHERE id_status = '$id_status' LIMIT 1");
    $data_status = mysqli_fetch_assoc($cek_status);

    if (!$data_status) {
        echo "<script>alert('Status barang tidak valid.'); window.history.back();</script>";
        exit;
    }

    $sudah_ditemukan = (trim((string) $data_status['nama_status']) === 'Sudah Ditemukan');

    // Jika status baru adalah "Sudah Ditemukan", langsung hapus laporan & file medianya
    if ($sudah_ditemukan) {
        hapusLaporanDanMedia($conn, $id_barang);
        echo "<script>alert('Status diubah menjadi Sudah Ditemukan. Laporan telah dihapus otomatis.'); window.location='" . $redirect_tujuan . "';</script>";
        exit;
    }

    // Hapus media yang dicentang pada hapus_media[]
    if (!empty($_POST['hapus_media']) && is_array($_POST['hapus_media'])) {
        foreach ($_POST['hapus_media'] as $id_media_raw) {
            $id_media = (int) $id_media_raw;
            if ($id_media <= 0) {
                continue;
            }
            $q_m = mysqli_query($conn, "SELECT nama_file FROM media_barang WHERE id_media = '$id_media' AND id_barang = '$id_barang' LIMIT 1");
            if ($q_m && $m = mysqli_fetch_assoc($q_m)) {
                $nama_file = basename((string) ($m['nama_file'] ?? ''));
                $path_file = __DIR__ . "/../uploads/" . $nama_file;
                if ($nama_file !== '' && is_file($path_file)) {
                    unlink($path_file);
                }
                mysqli_query($conn, "DELETE FROM media_barang WHERE id_media = '$id_media' AND id_barang = '$id_barang'");
            }
        }
    }

    // Upload media baru jika ada pada media_baru[]
    if (isset($_FILES['media_baru']) && !empty($_FILES['media_baru']['name']) && is_array($_FILES['media_baru']['name'])) {
        $allowed_foto  = ['jpg', 'jpeg', 'png', 'webp'];
        $allowed_video = ['mp4', 'webm'];
        $max_foto_size  = 5 * 1024 * 1024;
        $max_video_size = 50 * 1024 * 1024;

        $total_files = count($_FILES['media_baru']['name']);
        for ($i = 0; $i < $total_files; $i++) {
            $err = $_FILES['media_baru']['error'][$i] ?? UPLOAD_ERR_NO_FILE;
            if ($err === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($err !== UPLOAD_ERR_OK) {
                continue;
            }

            $orig_name = (string) ($_FILES['media_baru']['name'][$i] ?? '');
            $tmp_name  = (string) ($_FILES['media_baru']['tmp_name'][$i] ?? '');
            $size      = (int) ($_FILES['media_baru']['size'][$i] ?? 0);
            $ext       = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));

            $tipe_media = null;
            if (in_array($ext, $allowed_foto, true) && $size > 0 && $size <= $max_foto_size) {
                $tipe_media = 'foto';
            } elseif (in_array($ext, $allowed_video, true) && $size > 0 && $size <= $max_video_size) {
                $tipe_media = 'video';
            }

            if ($tipe_media !== null) {
                $new_nama = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $dest = __DIR__ . "/../uploads/" . $new_nama;
                if (move_uploaded_file($tmp_name, $dest)) {
                    $nama_file_esc = mysqli_real_escape_string($conn, $new_nama);
                    mysqli_query($conn, "INSERT INTO media_barang (id_barang, nama_file, tipe_media) VALUES ('$id_barang', '$nama_file_esc', '$tipe_media')");
                }
            }
        }
    }

    $query = "UPDATE barang SET
                id_kategori = '$id_kategori',
                id_status = '$id_status',
                nama_barang = '$nama_barang',
                status = '$status',
                lokasi = '$lokasi',
                deskripsi = '$deskripsi',
                kontak_wa = '$kontak_wa'
              WHERE id_barang = '$id_barang'";

    if (mysqli_query($conn, $query)) {
        header("Location: " . $redirect_tujuan);
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>