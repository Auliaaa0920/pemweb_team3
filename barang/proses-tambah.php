<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $id_user     = (int) ($_SESSION['id_user'] ?? 0);
    if ($id_user <= 0) {
        header("Location: ../auth/login.php");
        exit;
    }

    $nama_barang = mysqli_real_escape_string($conn, trim($_POST['nama_barang']));
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    $id_kategori = (int) $_POST['id_kategori'];
    $lokasi      = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $kontak_wa   = mysqli_real_escape_string($conn, trim($_POST['kontak_wa']));
    $deskripsi   = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $tanggal     = date('Y-m-d');

    $query_barang = "INSERT INTO barang (id_user, id_kategori, nama_barang, status, lokasi, tanggal, deskripsi, kontak_wa) 
                     VALUES ('$id_user', '$id_kategori', '$nama_barang', '$status', '$lokasi', '$tanggal', '$deskripsi', '$kontak_wa')";

    if (mysqli_query($conn, $query_barang)) {
        $id_barang = mysqli_insert_id($conn);

        $ekstensi_foto  = ['jpg', 'jpeg', 'png', 'webp'];
        $ekstensi_video = ['mp4', 'webm'];
        $max_foto_size  = 5 * 1024 * 1024;   // 5 MB
        $max_video_size = 50 * 1024 * 1024;  // 50 MB
        $folder_tujuan  = __DIR__ . "/../uploads/";

        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0777, true);
        }

        if (!empty($_FILES['media']['name'][0])) {
            foreach ($_FILES['media']['name'] as $i => $nama_asli) {
                $error_code = $_FILES['media']['error'][$i];
                if ($error_code === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                if ($error_code !== UPLOAD_ERR_OK) {
                    continue;
                }

                $tmp_name = $_FILES['media']['tmp_name'][$i];
                $ukuran   = (int) $_FILES['media']['size'][$i];
                $ext      = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));

                if (in_array($ext, $ekstensi_foto, true)) {
                    if ($ukuran > $max_foto_size) {
                        continue;
                    }
                    $tipe_media = 'foto';
                } elseif (in_array($ext, $ekstensi_video, true)) {
                    if ($ukuran > $max_video_size) {
                        continue;
                    }
                    $tipe_media = 'video';
                } else {
                    continue;
                }

                $new_nama = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $tujuan   = $folder_tujuan . $new_nama;

                if (move_uploaded_file($tmp_name, $tujuan)) {
                    $nama_file_aman = mysqli_real_escape_string($conn, $new_nama);
                    $query_media = "INSERT INTO media_barang (id_barang, nama_file, tipe_media) 
                                    VALUES ('$id_barang', '$nama_file_aman', '$tipe_media')";
                    mysqli_query($conn, $query_media);
                }
            }
        }

        header("Location: ../index.php");
        exit;
    } else {
        echo "Gagal menyimpan data database: " . mysqli_error($conn);
    }
}
?>