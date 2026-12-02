<?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../koneksi.php';

$is_admin      = (($_SESSION['role'] ?? '') === 'admin');
$id_user_login = (int) ($_SESSION['id_user'] ?? 0);
$url_kembali   = $is_admin ? "../admin/dashboard.php" : "../index.php";

// Daftar status (Belum Ditemukan / Sudah Ditemukan, dst.)
$daftar_status = [];
$q_status = mysqli_query($conn, "SELECT id_status, nama_status FROM status_barang ORDER BY id_status ASC");
while ($s = mysqli_fetch_assoc($q_status)) {
    $daftar_status[(int) $s['id_status']] = $s['nama_status'];
}

$pesan = '';

// ---------- PROSES SIMPAN ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_status'])) {
    $id_barang  = (int) ($_POST['id_barang'] ?? 0);
    $id_status  = (int) ($_POST['id_status'] ?? 0);
    $auto_hapus = isset($_POST['auto_hapus']);

    $cek    = mysqli_query($conn, "SELECT id_user FROM barang WHERE id_barang = '$id_barang' LIMIT 1");
    $barang = mysqli_fetch_assoc($cek);

    if (!$barang) {
        $pesan = 'Laporan tidak ditemukan.';
    } elseif (!$is_admin && (int) $barang['id_user'] !== $id_user_login) {
        $pesan = 'Akses ditolak. Kamu hanya bisa mengubah laporan milikmu sendiri.';
    } elseif (!isset($daftar_status[$id_status])) {
        $pesan = 'Status tidak valid.';
    } else {
        mysqli_query($conn, "UPDATE barang SET id_status = '$id_status' WHERE id_barang = '$id_barang'");

        if ($auto_hapus && $daftar_status[$id_status] === 'Sudah Ditemukan') {
            $get_media = mysqli_query($conn, "SELECT nama_file FROM media_barang WHERE id_barang = '$id_barang'");
            if ($get_media) {
                while ($row = mysqli_fetch_assoc($get_media)) {
                    $nama_file = basename($row['nama_file']);
                    $path_file = __DIR__ . "/../uploads/" . $nama_file;
                    if ($nama_file !== '' && is_file($path_file)) {
                        unlink($path_file);
                    }
                }
            }
            mysqli_query($conn, "DELETE FROM media_barang WHERE id_barang = '$id_barang'");
            mysqli_query($conn, "DELETE FROM barang WHERE id_barang = '$id_barang'");
            $pesan = 'Status diubah dan laporan dihapus otomatis.';
        } else {
            $pesan = 'Status berhasil diubah menjadi ' . $daftar_status[$id_status] . '.';
        }
    }
}

// ---------- AMBIL DAFTAR LAPORAN ----------
$sql = "SELECT barang.id_barang, barang.nama_barang, barang.status, barang.lokasi, barang.id_status, status_barang.nama_status
        FROM barang
        LEFT JOIN status_barang ON barang.id_status = status_barang.id_status";
if (!$is_admin) {
    $sql .= " WHERE barang.id_user = '$id_user_login'";
}
$sql .= " ORDER BY barang.id_barang DESC";
$laporan = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Status Laporan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; background: #f8fafc; color: #1e293b; }
        .wrap { max-width: 900px; margin: 0 auto; padding: 24px 20px 48px; }
        h1 { font-size: 1.4rem; margin: 0 0 4px; }
        .sub { color: #64748b; font-size: .9rem; margin: 0 0 20px; }
        .back { display: inline-block; margin-bottom: 16px; color: #2563eb; text-decoration: none; font-weight: 600; font-size: .9rem; }
        .pesan { background: #dcfce7; border: 1px solid #16a34a; color: #14532d; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: .9rem; }
        .item { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 12px; }
        .item-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: flex-start; }
        .judul { font-weight: 700; margin: 0 0 2px; }
        .lokasi { color: #64748b; font-size: .85rem; margin: 0; }
        .badge { font-size: .72rem; font-weight: 700; padding: 3px 9px; border-radius: 6px; color: #fff; }
        .b-hilang { background: #dc2626; }
        .b-temu { background: #2563eb; }
        .s-belum { background: #f59e0b; color: #0f172a; }
        .s-sudah { background: #16a34a; }
        form { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-top: 12px; padding-top: 12px; border-top: 1px solid #e2e8f0; }
        select { padding: 8px 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: .9rem; }
        label.cek { display: none; align-items: center; gap: 6px; font-size: .85rem; color: #b91c1c; }
        label.cek.tampil { display: inline-flex; }
        button { background: #2563eb; color: #fff; border: none; padding: 9px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .kosong { text-align: center; color: #64748b; padding: 40px 0; }
    </style>
</head>
<body>
<div class="wrap">
    <a class="back" href="<?php echo htmlspecialchars($url_kembali); ?>">&larr; Kembali</a>
    <h1>Kelola Status Laporan</h1>
    <p class="sub">Ubah status dari "Belum Ditemukan" menjadi "Sudah Ditemukan". Kamu juga bisa memilih untuk menghapus laporan otomatis setelah status disimpan.</p>

    <?php if ($pesan !== ''): ?>
        <div class="pesan"><?php echo htmlspecialchars($pesan); ?></div>
    <?php endif; ?>

    <?php if ($laporan && mysqli_num_rows($laporan) > 0): ?>
        <?php while ($r = mysqli_fetch_assoc($laporan)): ?>
            <?php $nama_status = $r['nama_status'] ?? 'Belum Ditemukan'; ?>
            <div class="item">
                <div class="item-top">
                    <div>
                        <p class="judul"><?php echo htmlspecialchars($r['nama_barang']); ?></p>
                        <p class="lokasi"><?php echo htmlspecialchars($r['lokasi']); ?></p>
                    </div>
                    <div>
                        <span class="badge <?php echo $r['status'] === 'Hilang' ? 'b-hilang' : 'b-temu'; ?>"><?php echo strtoupper(htmlspecialchars($r['status'])); ?></span>
                        <span class="badge <?php echo $nama_status === 'Sudah Ditemukan' ? 's-sudah' : 's-belum'; ?>"><?php echo htmlspecialchars($nama_status); ?></span>
                    </div>
                </div>

                <form method="POST" class="form-status">
                    <input type="hidden" name="id_barang" value="<?php echo (int) $r['id_barang']; ?>">
                    <select name="id_status" class="pilih-status">
                        <?php foreach ($daftar_status as $id_s => $nama_s): ?>
                            <option value="<?php echo $id_s; ?>" <?php echo $id_s === (int) $r['id_status'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($nama_s); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label class="cek">
                        <input type="checkbox" name="auto_hapus" value="1" class="cek-hapus">
                        Hapus laporan otomatis setelah disimpan
                    </label>
                    <button type="submit" name="simpan_status">Simpan</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="kosong">Belum ada laporan.</div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll(".form-status").forEach(function (form) {
    var pilih = form.querySelector(".pilih-status");
    var labelCek = form.querySelector("label.cek");
    var cek = form.querySelector(".cek-hapus");

    function atur() {
        var teks = pilih.options[pilih.selectedIndex].text.trim();
        if (teks === "Sudah Ditemukan") {
            labelCek.classList.add("tampil");
        } else {
            labelCek.classList.remove("tampil");
            cek.checked = false;
        }
    }

    pilih.addEventListener("change", atur);
    atur();

    form.addEventListener("submit", function (e) {
        if (cek.checked && !confirm("Laporan ini akan DIHAPUS PERMANEN setelah status disimpan. Lanjutkan?")) {
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>