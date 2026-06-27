<?php
$pageTitle = 'Edit Buku';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: buku.php');
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_buku = mysqli_real_escape_string($conn, trim($_POST['kode_buku']));
    $judul_buku = mysqli_real_escape_string($conn, trim($_POST['judul_buku']));
    $penulis = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $penerbit = mysqli_real_escape_string($conn, trim($_POST['penerbit']));
    $tahun_terbit = mysqli_real_escape_string($conn, trim($_POST['tahun_terbit']));
    $kategori = mysqli_real_escape_string($conn, trim($_POST['kategori']));
    $stok = (int) $_POST['stok'];

    $update = "UPDATE buku SET kode_buku='{$kode_buku}', judul_buku='{$judul_buku}', penulis='{$penulis}', penerbit='{$penerbit}', tahun_terbit='{$tahun_terbit}', kategori='{$kategori}', stok={$stok} WHERE id_buku={$id}";
    if (mysqli_query($conn, $update)) {
        header('Location: buku.php');
        exit;
    } else {
        $message = 'Gagal memperbarui buku. Silakan coba lagi.';
    }
}
$result = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku={$id}");
$buku = mysqli_fetch_assoc($result);
if (!$buku) {
    header('Location: buku.php');
    exit;
}
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Edit Buku</h1>
                <p>Perbarui informasi buku</p>
            </div>
        </div>
        <div class="form-card">
            <?php if ($message): ?>
                <div class="alert"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="kode_buku">Kode Buku</label>
                    <input type="text" name="kode_buku" id="kode_buku" value="<?= htmlspecialchars($buku['kode_buku']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="judul_buku">Judul Buku</label>
                    <input type="text" name="judul_buku" id="judul_buku" value="<?= htmlspecialchars($buku['judul_buku']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" name="penulis" id="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="penerbit">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" value="<?= htmlspecialchars($buku['penerbit']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="text" name="tahun_terbit" id="tahun_terbit" value="<?= htmlspecialchars($buku['tahun_terbit']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <input type="text" name="kategori" id="kategori" value="<?= htmlspecialchars($buku['kategori']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" name="stok" id="stok" value="<?= htmlspecialchars($buku['stok']) ?>" min="0" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-action">Perbarui</button>
                    <a href="buku.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>