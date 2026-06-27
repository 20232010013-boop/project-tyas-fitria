<?php
$pageTitle = 'Tambah Peminjaman';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
$message = '';
$anggotaResult = mysqli_query($conn, 'SELECT * FROM anggota ORDER BY nama_anggota');
$bukuResult = mysqli_query($conn, 'SELECT * FROM buku WHERE stok > 0 ORDER BY judul_buku');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota = (int) $_POST['id_anggota'];
    $id_buku = (int) $_POST['id_buku'];
    $tanggal_pinjam = mysqli_real_escape_string($conn, $_POST['tanggal_pinjam']);
    $tanggal_kembali = mysqli_real_escape_string($conn, $_POST['tanggal_kembali']);

    if ($id_anggota && $id_buku && $tanggal_pinjam && $tanggal_kembali) {
        $query = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES ({$id_anggota}, {$id_buku}, '{$tanggal_pinjam}', '{$tanggal_kembali}', 'Dipinjam')";
        if (mysqli_query($conn, $query)) {
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku={$id_buku}");
            header('Location: peminjaman.php');
            exit;
        }
        $message = 'Gagal menyimpan peminjaman. Silakan coba lagi.';
    } else {
        $message = 'Lengkapi semua field terlebih dahulu.';
    }
}
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Tambah Peminjaman</h1>
                <p>Catat transaksi peminjaman buku</p>
            </div>
        </div>
        <div class="form-card">
            <?php if ($message): ?>
                <div class="alert"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="id_anggota">Pilih Anggota</label>
                    <select name="id_anggota" id="id_anggota" required>
                        <option value="">Pilih anggota</option>
                        <?php while ($anggota = mysqli_fetch_assoc($anggotaResult)): ?>
                            <option value="<?= $anggota['id_anggota'] ?>"><?= htmlspecialchars($anggota['nama_anggota']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_buku">Pilih Buku</label>
                    <select name="id_buku" id="id_buku" required>
                        <option value="">Pilih buku</option>
                        <?php while ($buku = mysqli_fetch_assoc($bukuResult)): ?>
                            <option value="<?= $buku['id_buku'] ?>"><?= htmlspecialchars($buku['judul_buku']) ?> (stok: <?= $buku['stok'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tanggal_pinjam">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_kembali">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-action">Simpan</button>
                    <a href="peminjaman.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>