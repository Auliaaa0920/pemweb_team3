<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../koneksi.php';

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Laporan Barang</title>
    <link rel="stylesheet" href="tambah.css">
</head>
<body class="tambah-body">

    <div class="tambah-container">
        <div class="tambah-card">
            <!-- [MASUKKAN FOTO / GAMBAR BANNER DI SINI jika ingin menampilkan gambar header form secara manual] -->
            <h4 class="tambah-title">Buat Laporan Barang Baru</h4>

            <form action="proses-tambah.php" method="POST" enctype="multipart/form-data" class="tambah-form">
                <div class="tambah-field">
                    <label for="nama_barang" class="tambah-label">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" class="tambah-input" required placeholder="Contoh: Dompet Kulit Hitam">
                </div>

                <div class="tambah-row">
                    <div class="tambah-col">
                        <label for="status" class="tambah-label">Status Laporan</label>
                        <select id="status" name="status" class="tambah-select" required>
                            <option value="Hilang">HILANG</option>
                            <option value="Ditemukan">DITEMUKAN</option>
                        </select>
                    </div>
                    <div class="tambah-col">
                        <label for="id_kategori" class="tambah-label">Kategori</label>
                        <select id="id_kategori" name="id_kategori" class="tambah-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                                <option value="<?php echo $k['id_kategori']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="tambah-field">
                    <label for="lokasi" class="tambah-label">Lokasi Kampus</label>
                    <input type="text" id="lokasi" name="lokasi" class="tambah-input" required placeholder="Contoh: Gedung A / Kantin Utama">
                </div>

                <div class="tambah-field">
                    <label for="kontak_wa" class="tambah-label">Nomor WhatsApp Aktif</label>
                    <input type="text" id="kontak_wa" name="kontak_wa" class="tambah-input" required placeholder="Contoh: 628123456789 (awali dengan 62)">
                </div>

                <div class="tambah-field">
                    <label for="deskripsi" class="tambah-label">Deskripsi Barang</label>
                    <textarea id="deskripsi" name="deskripsi" class="tambah-textarea" rows="3" required placeholder="Ciri-ciri khusus barang..."></textarea>
                </div>

                <div class="tambah-field">
                    <label for="mediaPicker" class="tambah-label">Upload Foto / Video Barang</label>
                    <!-- [MASUKKAN FOTO / GAMBAR CONTOH DI SINI jika ingin menampilkan ilustrasi/panduan foto secara manual] -->

                    <div class="tambah-upload-group">
                        <input type="file" id="mediaPicker" class="tambah-input tambah-file-input"
                               accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,image/jpeg,image/png,image/webp,video/mp4,video/webm"
                               multiple>
                        <button type="button" id="btnTambahFile" class="tambah-btn tambah-btn-outline-primary tambah-btn-sm tambah-nowrap">
                            + Tambah File
                        </button>
                    </div>

                    <!-- Input asli yang menampung semua file antrean untuk dikirim ke proses-tambah.php -->
                    <input type="file" name="media[]" id="mediaFinal" class="tambah-hidden" multiple>

                    <div class="tambah-help">
                        Bisa pilih sekaligus atau klik <strong>+ Tambah File</strong> bertahap. Foto: JPG, JPEG, PNG, WEBP (maks. 5 MB) | Video: MP4, WEBM (maks. 50 MB).
                    </div>

                    <!-- Daftar file yang sudah terkumpul -->
                    <ul id="daftarFileTerpilih" class="tambah-file-list"></ul>
                </div>

                <div class="tambah-actions">
                    <a href="../index.php" class="tambah-btn tambah-btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="tambah-btn tambah-btn-primary tambah-btn-bold">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="tambah.js"></script>
</body>
</html>