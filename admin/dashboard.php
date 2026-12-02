<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak! Anda bukan admin.'); window.location='../index.php';</script>";
    exit;
}

include '../koneksi.php';

$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$d_total = mysqli_fetch_assoc($q_total)['total'] ?? 0;

$q_barang = mysqli_query($conn, "SELECT * FROM barang");

$nama_admin = $_SESSION['nama_lengkap'] ?? ($_SESSION['username'] ?? 'Admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Campus Lost & Found</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body class="admin-body">

    <nav class="admin-navbar">
        <div class="admin-container admin-navbar-inner">
            <span class="admin-brand">🛠️ Admin Panel | Campus Lost &amp; Found</span>
            <div class="admin-navbar-menu">
                <span class="admin-greeting">Halo, Admin <strong><?php echo htmlspecialchars($nama_admin); ?></strong></span>
                <a href="../index.php" class="admin-btn admin-btn-outline">Lihat Website</a>
                <a href="../auth/logout.php" class="admin-btn admin-btn-danger" id="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-container admin-content">
        <h2 class="admin-title">Dashboard Administrator</h2>

        <div class="admin-stat-grid">
            <div class="admin-card admin-card-stat">
                <h5 class="admin-card-label">Total Seluruh Laporan</h5>
                <h2 class="admin-card-number"><?php echo (int)$d_total; ?></h2>
            </div>
        </div>

        <div class="admin-card admin-card-manage">
            <div class="admin-table-header">
                <h4 class="admin-card-heading">Kelola Laporan Barang</h4>
                <a href="../index.php" class="admin-btn admin-btn-dark">Lihat di Beranda Utama</a>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th class="admin-col-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($q_barang && mysqli_num_rows($q_barang) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($q_barang)): ?>
                                <?php
                                    $first_col = array_key_first($row);
                                    $id_barang = $row['id'] ?? ($row['id_barang'] ?? ($first_col ? $row[$first_col] : 0));
                                    $nama_barang = $row['nama_barang'] ?? '-';
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td class="admin-td-bold"><?php echo htmlspecialchars($nama_barang); ?></td>
                                    <td><?php echo htmlspecialchars($row['lokasi'] ?? '-'); ?></td>
                                    <td><span class="admin-badge"><?php echo htmlspecialchars($row['status'] ?? '-'); ?></span></td>
                                    <td class="admin-col-center">
                                        <div class="admin-aksi-group">
                                            <a href="../barang/edit.php?id=<?php echo (int)$id_barang; ?>" class="admin-btn admin-btn-edit">
                                                <svg class="admin-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            <a href="../barang/hapus.php?id=<?php echo (int)$id_barang; ?>"
                                               class="admin-btn admin-btn-danger admin-btn-hapus"
                                               data-nama="<?php echo htmlspecialchars($nama_barang, ENT_QUOTES); ?>">
                                                <svg class="admin-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                                </svg>
                                                <span>Hapus</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="admin-empty-row">Belum ada data laporan barang.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="dashboard.js"></script>
</body>
</html>