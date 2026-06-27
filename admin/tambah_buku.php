<?php
$pageTitle = 'Tambah Buku';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_buku = mysqli_real_escape_string($conn, trim($_POST['kode_buku']));
    $judul_buku = mysqli_real_escape_string($conn, trim($_POST['judul_buku']));
    $penulis = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $penerbit = mysqli_real_escape_string($conn, trim($_POST['penerbit']));
    $tahun_terbit = mysqli_real_escape_string($conn, trim($_POST['tahun_terbit']));
    $kategori = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $stok = (int) $_POST['stok'];

    $query = "INSERT INTO buku (kode_buku, judul_buku, penulis, penerbit, tahun_terbit, kategori, stok) VALUES ('{$kode_buku}', '{$judul_buku}', '{$penulis}', '{$penerbit}', '{$tahun_terbit}', '{$kategori}', {$stok})";
    if (mysqli_query($conn, $query)) {
        header('Location: buku.php');
        exit;
    } else {
        $message = 'Gagal menyimpan buku. Silakan coba lagi.';
    }
}
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Tambah Buku</h1>
                <p>Isi data buku baru</p>
            </div>
        </div>
        <div class="form-card">
            <?php if ($message): ?>
                <div class="alert"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="kode_buku">Kode Buku</label>
                    <input type="text" name="kode_buku" id="kode_buku" required>
                </div>
                <div class="form-group">
                    <label for="judul_buku">Judul Buku</label>
                    <input type="text" name="judul_buku" id="judul_buku" required>
                </div>
                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" name="penulis" id="penulis" required>
                </div>
                <div class="form-group">
                    <label for="penerbit">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" required>
                </div>
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="text" name="tahun_terbit" id="tahun_terbit" required>
                </div>
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" name="kategori" id="kategori" required>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" name="stok" id="stok" value="1" min="0" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-action">Simpan</button>
                    <a href="buku.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>