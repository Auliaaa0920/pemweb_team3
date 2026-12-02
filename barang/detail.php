<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: ../index.php");
    exit;
}

$sql = "SELECT barang.*, kategori.nama_kategori, user.username AS nama_pengunggah, status_barang.nama_status
        FROM barang
        JOIN kategori ON barang.id_kategori = kategori.id_kategori
        LEFT JOIN user ON barang.id_user = user.id_user
        LEFT JOIN status_barang ON barang.id_status = status_barang.id_status
        WHERE barang.id_barang = '$id'
        LIMIT 1";

$query = mysqli_query($conn, $sql);
$barang = mysqli_fetch_assoc($query);

if (!$barang) {
    echo "<script>alert('Laporan barang tidak ditemukan.'); window.location='../index.php';</script>";
    exit;
}

$media_items = [];
$q_media = mysqli_query($conn, "SELECT nama_file, tipe_media FROM media_barang WHERE id_barang = '$id' ORDER BY id_media ASC");
if ($q_media) {
    while ($m = mysqli_fetch_assoc($q_media)) {
        $media_items[] = $m;
    }
}

$is_admin       = (($_SESSION['role'] ?? '') === 'admin');
$login_user_id  = (int) ($_SESSION['id_user'] ?? 0);
$pemilik_id     = (int) ($barang['id_user'] ?? 0);
$is_pemilik     = ($login_user_id > 0 && $login_user_id === $pemilik_id);
$boleh_kelola   = ($is_admin || $is_pemilik);
$nama_status    = $barang['nama_status'] ?? 'Belum Ditemukan';

$wa_clean = preg_replace('/[^0-9]/', '', (string) ($barang['kontak_wa'] ?? ''));

$jenis_class = ($barang['status'] === 'Hilang') ? 'detail-badge-danger' : 'detail-badge-primary';
$status_class = ($nama_status === 'Sudah Ditemukan') ? 'detail-badge-success' : 'detail-badge-warning';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang - <?php echo htmlspecialchars($barang['nama_barang']); ?></title>
    <link rel="stylesheet" href="detail.css">
</head>
<body class="detail-body">

    <nav class="detail-navbar">
        <div class="detail-container detail-nav-inner">
            <a class="detail-brand" href="../index.php">
                <div class="detail-brand-badge">
                    <img src="iconbutton.png" alt="Logo Campus Lost & Found" class="detail-logo-img">
                </div>
                <div>
                    <span class="detail-brand-title">Campus<span class="detail-brand-accent">Lost&amp;Found</span></span>
                    <span class="detail-brand-sub">PORTAL INFORMASI KAMPUS</span>
                </div>
            </a>

            <div class="detail-nav-actions">
                <a href="../index.php" class="detail-btn detail-btn-outline-secondary detail-btn-sm">
                    <img src="iconpanahkiri.png" alt="" class="detail-icon-img">
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="detail-container detail-main">
        <div class="detail-card">
            <div class="detail-grid">
                <div class="detail-media-panel">
                    <?php if (empty($media_items)): ?>
                        <img src="../uploads/default.jpg" class="detail-media-single" alt="Tidak ada media">
                    <?php elseif (count($media_items) === 1): ?>
                        <?php
                        $item = $media_items[0];
                        $file_url = "../uploads/" . rawurlencode($item['nama_file']);
                        $ext_item = strtolower(pathinfo($item['nama_file'], PATHINFO_EXTENSION));
                        ?>
                        <?php if ($item['tipe_media'] === 'video'): ?>
                            <video class="detail-media-video" controls preload="metadata">
                                <source src="<?php echo $file_url; ?>" type="video/<?php echo htmlspecialchars($ext_item); ?>">
                            </video>
                        <?php else: ?>
                            <img src="<?php echo $file_url; ?>" class="detail-media-single" alt="<?php echo htmlspecialchars($barang['nama_barang']); ?>">
                        <?php endif; ?>
                    <?php else: ?>
                        <div id="carouselDetailMedia" class="detail-carousel" data-active-index="0">
                            <div class="detail-carousel-track">
                                <?php foreach ($media_items as $idx => $item): ?>
                                    <?php
                                    $file_url = "../uploads/" . rawurlencode($item['nama_file']);
                                    $ext_item = strtolower(pathinfo($item['nama_file'], PATHINFO_EXTENSION));
                                    ?>
                                    <div class="detail-carousel-slide <?php echo $idx === 0 ? 'is-active' : ''; ?>">
                                        <?php if ($item['tipe_media'] === 'video'): ?>
                                            <video class="detail-media-video" controls preload="metadata">
                                                <source src="<?php echo $file_url; ?>" type="video/<?php echo htmlspecialchars($ext_item); ?>">
                                            </video>
                                        <?php else: ?>
                                            <img src="<?php echo $file_url; ?>" class="detail-media-single" alt="<?php echo htmlspecialchars($barang['nama_barang']); ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button class="detail-carousel-btn detail-carousel-prev" type="button" id="btnPrevMedia" aria-label="Sebelumnya">
                                <img src="iconpanahkiri.png" alt="Sebelumnya" class="detail-nav-arrow-img">
                            </button>
                            <button class="detail-carousel-btn detail-carousel-next" type="button" id="btnNextMedia" aria-label="Berikutnya">
                                <img src="iconpanahkanan.png" alt="Berikutnya" class="detail-nav-arrow-img">
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-info-panel">
                    <div class="detail-badges">
                        <span class="detail-badge <?php echo $jenis_class; ?>">
                            <?php echo strtoupper($barang['status']); ?>
                        </span>
                        <span class="detail-badge detail-badge-secondary">
                            <?php echo htmlspecialchars($barang['nama_kategori']); ?>
                        </span>
                        <span class="detail-badge <?php echo $status_class; ?>">
                            <?php echo htmlspecialchars($nama_status); ?>
                        </span>
                    </div>

                    <h2 class="detail-title"><?php echo htmlspecialchars($barang['nama_barang']); ?></h2>

                    <div class="detail-meta">
                        <div class="detail-meta-item">
                            <img src="iconlokasi.png" alt="" class="detail-icon-img">
                            <strong>Lokasi:</strong> <?php echo htmlspecialchars($barang['lokasi']); ?>
                        </div>
                        <div class="detail-meta-item">
                            <img src="iconprofil.png" alt="" class="detail-icon-img">
                            <strong>Diunggah oleh:</strong> <?php echo htmlspecialchars($barang['nama_pengunggah'] ?? 'Pengguna'); ?>
                        </div>
                        <div class="detail-meta-item">
                            <img src="iconkalender.png" alt="" class="detail-icon-img">
                            <strong>Tanggal Laporan:</strong> <?php echo date('d M Y', strtotime($barang['tanggal'])); ?>
                        </div>
                    </div>

                    <hr class="detail-divider">

                    <div class="detail-desc-box">
                        <h6 class="detail-desc-heading">Deskripsi Lengkap Barang</h6>
                        <p class="detail-desc-text"><?php echo htmlspecialchars($barang['deskripsi']); ?></p>
                    </div>

                    <div class="detail-cta-group">
                        <?php if ($wa_clean !== ''): ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($wa_clean); ?>" target="_blank" rel="noopener" class="detail-btn detail-btn-success detail-btn-lg">
                                <img src="waicon.png" alt="" class="detail-icon-img">
                                <span>Hubungi WhatsApp</span>
                            </a>
                        <?php endif; ?>

                        <?php if ($boleh_kelola): ?>
                            <div class="detail-owner-actions">
                                <a href="edit.php?id=<?php echo (int) $barang['id_barang']; ?>" class="detail-btn detail-btn-outline-primary detail-half">
                                    <img src="iconedit.png" alt="" class="detail-icon-img">
                                    <span>Edit Laporan</span>
                                </a>
                                <a href="hapus.php?id=<?php echo (int) $barang['id_barang']; ?>" class="detail-btn detail-btn-outline-danger detail-half" id="btnHapusDetail">
                                    <img src="iconhapus.png" alt="" class="detail-icon-img">
                                    <span>Hapus Laporan</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="detail.js"></script>
</body>
</html>