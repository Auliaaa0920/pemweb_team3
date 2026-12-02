<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../koneksi.php';

$is_admin = (($_SESSION['role'] ?? '') === 'admin');
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_user_login = (int) ($_SESSION['id_user'] ?? 0);

if ($id <= 0 || (!$is_admin && $id_user_login <= 0)) {
    header("Location: " . ($is_admin ? "../admin/dashboard.php" : "../index.php"));
    exit;
}

$q_barang = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = '$id' LIMIT 1");
$barang = mysqli_fetch_assoc($q_barang);

if (!$barang) {
    $tujuan_kosong = $is_admin ? "../admin/dashboard.php" : "../index.php";
    echo "<script>alert('Data laporan tidak ditemukan!'); window.location='{$tujuan_kosong}';</script>";
    exit;
}

if (!$is_admin && (int) ($barang['id_user'] ?? 0) !== $id_user_login) {
    echo "<script>alert('Akses ditolak! Anda hanya bisa mengedit laporan yang Anda unggah sendiri.'); window.location='../index.php';</script>";
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
$status_list = mysqli_query($conn, "SELECT * FROM status_barang ORDER BY id_status ASC");

$media_list = [];
$q_media = mysqli_query($conn, "SELECT id_media, nama_file, tipe_media FROM media_barang WHERE id_barang = '$id' ORDER BY id_media ASC");
if ($q_media) {
    while ($m = mysqli_fetch_assoc($q_media)) {
        $media_list[] = $m;
    }
}

$url_batal = $is_admin ? "../admin/dashboard.php" : "../index.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan Barang</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body class="edit-body">
    <div class="edit-container">
        <div class="edit-card">
            <h4 class="edit-title">Edit Laporan Barang</h4>

            <form action="proses-edit.php" method="POST" enctype="multipart/form-data" class="edit-form" id="form-edit-barang">
                <input type="hidden" name="id_barang" value="<?php echo (int) $barang['id_barang']; ?>">

                <div class="edit-field">
                    <label for="nama_barang" class="edit-label">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" class="edit-input" value="<?php echo htmlspecialchars($barang['nama_barang']); ?>" required>
                </div>

                <div class="edit-row">
                    <div class="edit-col">
                        <label for="status" class="edit-label">Jenis Laporan</label>
                        <select id="status" name="status" class="edit-select" required>
                            <option value="Hilang" <?php echo $barang['status'] == 'Hilang' ? 'selected' : ''; ?>>HILANG</option>
                            <option value="Ditemukan" <?php echo $barang['status'] == 'Ditemukan' ? 'selected' : ''; ?>>DITEMUKAN</option>
                        </select>
                    </div>

                    <div class="edit-col">
                        <label for="id_status" class="edit-label">Status Barang</label>
                        <select id="id_status" name="id_status" class="edit-select" required>
                            <?php while ($st = mysqli_fetch_assoc($status_list)): ?>
                                <option value="<?php echo (int) $st['id_status']; ?>" <?php echo ((int) $st['id_status'] === (int) ($barang['id_status'] ?? 0)) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($st['nama_status']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <small class="edit-help">Catatan: Jika diubah menjadi "Sudah Ditemukan", laporan akan otomatis dihapus saat disimpan.</small>
                    </div>

                    <div class="edit-col">
                        <label for="id_kategori" class="edit-label">Kategori</label>
                        <select id="id_kategori" name="id_kategori" class="edit-select" required>
                            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                                <option value="<?php echo (int) $k['id_kategori']; ?>" <?php echo (int) $k['id_kategori'] == (int) $barang['id_kategori'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($k['nama_kategori']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="edit-field">
                    <label for="lokasi" class="edit-label">Lokasi Kampus</label>
                    <input type="text" id="lokasi" name="lokasi" class="edit-input" value="<?php echo htmlspecialchars($barang['lokasi']); ?>" required>
                </div>

                <div class="edit-field">
                    <label for="kontak_wa" class="edit-label">Nomor WhatsApp Aktif</label>
                    <input type="text" id="kontak_wa" name="kontak_wa" class="edit-input" value="<?php echo htmlspecialchars($barang['kontak_wa']); ?>" required>
                </div>

                <div class="edit-field">
                    <label for="deskripsi" class="edit-label">Deskripsi Barang</label>
                    <textarea id="deskripsi" name="deskripsi" class="edit-textarea" rows="4" required><?php echo htmlspecialchars($barang['deskripsi']); ?></textarea>
                </div>

                <div class="edit-field">
                    <span class="edit-label">Media Saat Ini</span>
                    <?php if (empty($media_list)): ?>
                        <p class="edit-muted edit-no-margin">Belum ada foto atau video yang terunggah.</p>
                    <?php else: ?>
                        <div class="edit-media-grid">
                            <?php foreach ($media_list as $m): ?>
                                <?php $file_url = "../uploads/" . rawurlencode($m['nama_file']); ?>
                                <div class="edit-media-item">
                                    <div class="edit-media-preview">
                                        <?php if ($m['tipe_media'] === 'video'): ?>
                                            <video class="edit-media-el" controls preload="metadata">
                                                <source src="<?php echo $file_url; ?>">
                                            </video>
                                        <?php else: ?>
                                            <img src="<?php echo $file_url; ?>" class="edit-media-el" alt="Media barang">
                                        <?php endif; ?>
                                    </div>
                                    <div class="edit-check-row">
                                        <input class="edit-checkbox" type="checkbox" name="hapus_media[]" value="<?php echo (int) $m['id_media']; ?>" id="hapusMedia<?php echo (int) $m['id_media']; ?>">
                                        <label class="edit-check-label" for="hapusMedia<?php echo (int) $m['id_media']; ?>">
                                            Hapus file ini
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="edit-field">
                    <label for="mediaBaru" class="edit-label">Tambah Foto / Video Baru (Opsional)</label>
                    <input type="file" name="media_baru[]" id="mediaBaru" class="edit-input edit-file-input"
                           accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,image/jpeg,image/png,image/webp,video/mp4,video/webm"
                           multiple>
                    <div class="edit-help">
                        Foto: JPG, JPEG, PNG, WEBP (maks. 5 MB) | Video: MP4, WEBM (maks. 50 MB). Biarkan kosong jika tidak ingin menambah media.
                    </div>
                </div>

                <div class="edit-actions">
                    <a href="<?php echo htmlspecialchars($url_batal); ?>" class="edit-btn edit-btn-secondary">Batal</a>
                    <button type="submit" name="update" class="edit-btn edit-btn-primary edit-btn-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="edit.js"></script>
</body>
</html>