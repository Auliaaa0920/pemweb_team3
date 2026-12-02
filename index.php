<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

include 'koneksi.php';

$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';
$progres_filter = isset($_GET['progres']) ? mysqli_real_escape_string($conn, $_GET['progres']) : '';

$sql = "SELECT barang.*, kategori.nama_kategori, user.username AS nama_pengunggah, status_barang.nama_status
        FROM barang
        JOIN kategori ON barang.id_kategori = kategori.id_kategori
        LEFT JOIN user ON barang.id_user = user.id_user
        LEFT JOIN status_barang ON barang.id_status = status_barang.id_status
        WHERE 1=1";

if ($keyword != '') {
    $sql .= " AND (barang.nama_barang LIKE '%$keyword%' OR barang.lokasi LIKE '%$keyword%')";
}
if ($status_filter != '') {
    $sql .= " AND barang.status = '$status_filter'";
}
if ($kategori_filter != '') {
    $sql .= " AND barang.id_kategori = '$kategori_filter'";
}
if ($progres_filter != '') {
    $sql .= " AND status_barang.nama_status = '$progres_filter'";
}

$sql .= " ORDER BY barang.id_barang DESC";
$query = mysqli_query($conn, $sql);

$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$d_total = mysqli_fetch_assoc($q_total)['total'];

$q_hilang = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang WHERE status = 'Hilang'");
$d_hilang = mysqli_fetch_assoc($q_hilang)['total'];

$q_ditemukan = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang WHERE status = 'Ditemukan'");
$d_ditemukan = mysqli_fetch_assoc($q_ditemukan)['total'];

$kategori_list = mysqli_query($conn, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost &amp; Found - Portal Informasi Kampus</title>
    <link rel="stylesheet" href="index.css">
</head>
<body class="page-wrapper">

    <nav class="navbar">
        <div class="container nav-inner">
            <a class="brand" href="index.php">
                <div class="brand-icon">
                    <img src="logoLF.png" alt="Logo" class="icon-img icon-brand">
                </div>
                <div>
                    <span class="brand-name">Campus<span>Lost&amp;Found</span></span>
                    <span class="brand-sub">PORTAL INFORMASI KAMPUS</span>
                </div>
            </a>

            <button class="nav-toggle" type="button" id="navToggle" aria-label="Buka navigasi" aria-expanded="false">
                <img src="iconbutton.png" alt="Menu" class="icon-img">
            </button>

            <div class="nav-collapse" id="navCollapse">
                <ul class="nav-links">
                    <li><a href="index.php" class="active">Beranda</a></li>
                    <li><a href="#daftar-laporan">Cari Barang</a></li>
                    <li><a href="index.php?status=Hilang">Barang Hilang</a></li>
                    <li><a href="index.php?status=Ditemukan">Barang Ditemukan</a></li>
                </ul>

                <div class="nav-actions">
                    <span class="greeting">Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <a href="admin/dashboard.php" class="btn btn-dark btn-sm">Panel Admin</a>
                    <?php endif; ?>

                    <a href="barang/tambah.php" class="btn btn-warning">
                        <img src="icontambah.png" alt="" class="icon-img">
                        Buat Laporan
                    </a>
                    <a href="auth/logout.php" class="btn btn-outline-danger btn-sm" data-confirm="Yakin ingin keluar?">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container hero-inner">
            <span class="hero-badge">
                <img src="iconcentangresmi.png" alt="" class="icon-img">
                Platform Resmi Terpusat Kampus
            </span>
            <h1 class="hero-title">Kehilangan atau Menemukan<br>Barang di Kampus?</h1>
            <p class="hero-subtitle">
                Laporkan barang hilang atau bantu teman mahasiswa menemukan barang milik mereka dengan cepat, aman, dan mudah terverifikasi.
            </p>

            <form action="index.php" method="GET" class="search-box">
                <div class="search-input-wrap">
                    <img src="iconcari.png" alt="Cari" class="icon-img">
                    <input
                        type="text"
                        name="cari"
                        placeholder="Cari barang (contoh: Kunci, KTM, Tumbler)..."
                        value="<?php echo htmlspecialchars($keyword); ?>"
                    >
                </div>
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if ($keyword != '' || $status_filter != '' || $kategori_filter != '' || $progres_filter != ''): ?>
                    <a href="index.php" class="btn btn-outline-muted">Reset</a>
                <?php endif; ?>
            </form>

            <div class="category-pills">
                <span class="category-label">Kategori Populer:</span>
                <a href="index.php" class="pill <?php echo $kategori_filter == '' ? 'pill-active' : ''; ?>">Semua</a>
                <?php while ($kat = mysqli_fetch_assoc($kategori_list)): ?>
                    <?php $is_kat_active = ($kategori_filter == (string) $kat['id_kategori']); ?>
                    <a href="index.php?kategori=<?php echo $kat['id_kategori']; ?>" class="pill <?php echo $is_kat_active ? 'pill-active' : ''; ?>">
                        <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="stat-card">
            <div class="stat-item">
                <h3 class="stat-num text-primary"><?php echo $d_total; ?></h3>
                <span class="stat-label">Total Laporan</span>
            </div>
            <div class="stat-item">
                <h3 class="stat-num text-danger"><?php echo $d_hilang; ?></h3>
                <span class="stat-label">Barang Hilang</span>
            </div>
            <div class="stat-item">
                <h3 class="stat-num text-success"><?php echo $d_ditemukan; ?></h3>
                <span class="stat-label">Barang Ditemukan</span>
            </div>
        </div>
    </div>

    <main id="daftar-laporan" class="container main-content">
        <div class="section-header">
            <div>
                <h4 class="section-title">Daftar Laporan Barang</h4>
                <p class="section-subtitle">Temukan barang milikmu atau bantu kembalikan barang orang lain.</p>
            </div>
            <div class="filter-tabs" role="group">
                <a href="index.php" class="filter-btn <?php echo $status_filter == '' ? 'active' : ''; ?>">Semua Status</a>
                <a href="index.php?status=Hilang" class="filter-btn filter-danger <?php echo $status_filter == 'Hilang' ? 'active' : ''; ?>">Hilang</a>
                <a href="index.php?status=Ditemukan" class="filter-btn filter-success <?php echo $status_filter == 'Ditemukan' ? 'active' : ''; ?>">Ditemukan</a>
            </div>
        </div>

        <div class="cards-grid">
            <?php if (mysqli_num_rows($query) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <?php
                    $id_barang_curr = (int) $row['id_barang'];
                    $q_media = mysqli_query($conn, "SELECT nama_file, tipe_media FROM media_barang WHERE id_barang = $id_barang_curr ORDER BY id_media ASC");
                    $media_items = [];
                    while ($m = mysqli_fetch_assoc($q_media)) {
                        $media_items[] = $m;
                    }

                    $login_user_id = (int) ($_SESSION['id_user'] ?? 0);
                    $pemilik_id    = (int) ($row['id_user'] ?? 0);
                    $is_pemilik    = ($login_user_id > 0 && $login_user_id === $pemilik_id);
                    $nama_status   = $row['nama_status'] ?? 'Belum Ditemukan';
                    $deskripsi_raw = (string) ($row['deskripsi'] ?? '');
                    $deskripsi_ringkas = mb_strlen($deskripsi_raw) > 95
                        ? mb_substr($deskripsi_raw, 0, 95) . '...'
                        : $deskripsi_raw;
                    ?>
                    <article class="card">
                        <div class="card-media">
                            <?php if (empty($media_items)): ?>
                                <img src="iconboxkosong.png" alt="Tidak ada media" style="object-fit: contain; padding: 36px; opacity: 0.65;">
                            <?php elseif (count($media_items) === 1): ?>
                                <?php
                                $item = $media_items[0];
                                $file_url = "uploads/" . rawurlencode($item['nama_file']);
                                $ext_item = strtolower(pathinfo($item['nama_file'], PATHINFO_EXTENSION));
                                ?>
                                <?php if ($item['tipe_media'] === 'video'): ?>
                                    <video controls preload="metadata">
                                        <source src="<?php echo $file_url; ?>" type="video/<?php echo htmlspecialchars($ext_item); ?>">
                                    </video>
                                <?php else: ?>
                                    <img src="<?php echo $file_url; ?>" alt="<?php echo htmlspecialchars($row['nama_barang']); ?>">
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="slider" data-slider>
                                    <div class="slider-track">
                                        <?php foreach ($media_items as $item): ?>
                                            <?php
                                            $file_url = "uploads/" . rawurlencode($item['nama_file']);
                                            $ext_item = strtolower(pathinfo($item['nama_file'], PATHINFO_EXTENSION));
                                            ?>
                                            <div class="slide">
                                                <?php if ($item['tipe_media'] === 'video'): ?>
                                                    <video controls preload="metadata">
                                                        <source src="<?php echo $file_url; ?>" type="video/<?php echo htmlspecialchars($ext_item); ?>">
                                                    </video>
                                                <?php else: ?>
                                                    <img src="<?php echo $file_url; ?>" alt="<?php echo htmlspecialchars($row['nama_barang']); ?>">
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button class="slider-btn prev" type="button" data-prev aria-label="Sebelumnya">
                                        <img src="iconpanahkiri.png" alt="Sebelumnya" class="icon-img icon-slider">
                                    </button>
                                    <button class="slider-btn next" type="button" data-next aria-label="Berikutnya">
                                        <img src="iconpanahkanan.png" alt="Berikutnya" class="icon-img icon-slider">
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-body">
                            <div class="badges">
                                <span class="badge <?php echo $row['status'] == 'Hilang' ? 'badge-danger' : 'badge-primary'; ?>">
                                    <?php echo strtoupper($row['status']); ?>
                                </span>
                                <span class="badge badge-secondary">
                                    <?php echo htmlspecialchars($row['nama_kategori']); ?>
                                </span>
                                <span class="badge <?php echo $nama_status === 'Sudah Ditemukan' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo htmlspecialchars($nama_status); ?>
                                </span>
                            </div>

                            <h5 class="card-title"><?php echo htmlspecialchars($row['nama_barang']); ?></h5>
                            <p class="card-location">
                                <img src="iconlokasi.png" alt="" class="icon-img">
                                <?php echo htmlspecialchars($row['lokasi']); ?>
                            </p>
                            <p class="card-desc">
                                <?php echo htmlspecialchars($deskripsi_ringkas); ?>
                            </p>

                            <div class="card-actions">
                                <a href="barang/detail.php?id=<?php echo $id_barang_curr; ?>" class="btn btn-outline-primary btn-sm">
                                    <img src="iconmata.png" alt="" class="icon-img">
                                    Lihat Detail &amp; Deskripsi
                                </a>
                                <a href="https://wa.me/<?php echo htmlspecialchars($row['kontak_wa']); ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm">
                                    <img src="waicon.png" alt="" class="icon-img">
                                    Hubungi WhatsApp
                                </a>
                            </div>

                            <div class="card-meta">
                                <div class="meta-info">
                                    <span>
                                        <img src="iconprofil.png" alt="" class="icon-img">
                                        <?php echo htmlspecialchars($row['nama_pengunggah'] ?? 'Pengguna'); ?>
                                    </span>
                                    <span>
                                        <img src="iconkalender.png" alt="" class="icon-img">
                                        <?php echo date('d M Y', strtotime($row['tanggal'])); ?>
                                    </span>
                                </div>

                                <?php if ($is_pemilik): ?>
                                    <div class="owner-actions">
                                        <a href="barang/edit.php?id=<?php echo $row['id_barang']; ?>" class="link-edit">Edit</a>
                                        <a href="barang/hapus.php?id=<?php echo $row['id_barang']; ?>" class="link-delete" data-confirm="Yakin ingin menghapus laporan ini?">Hapus</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <img src="iconboxkosong.png" alt="Kosong" class="icon-img icon-empty">
                    <p class="empty-title">Belum ada laporan barang yang ditemukan.</p>
                    <p class="empty-sub">Coba ubah kata kunci pencarian atau buat laporan baru.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col-main">
                    <div class="brand">
                        <div class="brand-icon">
                            <img src="logoLF.png" alt="Logo" class="icon-img icon-brand">
                        </div>
                        <span class="brand-name brand-name-light">CampusLost&amp;Found</span>
                    </div>
                    <p class="footer-desc">
                        Sistem informasi terpadu pelaporan barang hilang dan penemuan barang di area lingkungan kampus. Membantu mempercepat pengembalian hak pemilik secara efisien.
                    </p>
                </div>

                <div>
                    <h6 class="footer-heading">Tautan Cepat</h6>
                    <ul class="footer-links">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="index.php?status=Hilang">Laporan Kehilangan</a></li>
                        <li><a href="index.php?status=Ditemukan">Laporan Penemuan</a></li>
                        <li><a href="barang/tambah.php">Form Pelaporan</a></li>
                    </ul>
                </div>

                <div>
                    <h6 class="footer-heading">Pusat Bantuan</h6>
                    <p class="footer-text">Satpam Utama / Pos Keamanan</p>
                    <p class="footer-text">Gedung Student Center Lt. 1</p>
                    <p class="footer-text">Email: helpdesk@campus.ac.id</p>
                </div>
            </div>

            <hr class="footer-divider">

            <div class="footer-bottom">
                <div>&copy; 2026 Campus Lost &amp; Found System. All rights reserved.</div>
                <div>Dibuat khusus untuk Kemudahan Mahasiswa &amp; Civitas Academica</div>
            </div>
        </div>
    </footer>

    <script src="index.js"></script>
</body>
</html>