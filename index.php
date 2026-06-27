<?php
require_once __DIR__ . '/config/koneksi.php';
$queryBuku = mysqli_query($conn, 'SELECT COUNT(*) as total FROM buku');
$total = mysqli_fetch_assoc($queryBuku)['total'] ?? 0;
$queryAnggota = mysqli_query($conn, 'SELECT COUNT(*) as total FROM anggota');
$totalAnggota = mysqli_fetch_assoc($queryAnggota)['total'] ?? 0;
$queryPinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dipinjam'");
$totalPinjam = mysqli_fetch_assoc($queryPinjam)['total'] ?? 0;
?>
<?php $pageTitle = 'Aplikasi Peminjaman Buku'; $baseUrl = '.'; include __DIR__ . '/partials/header.php'; ?>
<div class="landing-container">
    <?php include __DIR__ . '/partials/navbar.php'; ?>
    <section class="hero">
        <div class="hero-content">
            <span class="badge">Aplikasi Peminjaman Buku</span>
            <h1>Solusi Sederhana untuk Kelola Buku Perpustakaan</h1>
            <p>Kelola data buku, anggota, peminjaman, pengembalian, dan laporan dengan mudah dan cepat.</p>
            <a href="admin/dashboard.php" class="btn btn-primary">Buka Dashboard Admin</a>
        </div>
        <div class="hero-visual">
            <div class="hero-card">
                <h2>Total Buku</h2>
                <p><?= $total ?></p>
            </div>
            <div class="hero-card">
                <h2>Total Anggota</h2>
                <p><?= $totalAnggota ?></p>
            </div>
            <div class="hero-card">
                <h2>Sedang Dipinjam</h2>
                <p><?= $totalPinjam ?></p>
            </div>
        </div>
    </section>
    <section class="features-section">
        <h2>Fitur Aplikasi</h2>
        <div class="feature-grid">
            <div class="feature-card"><h3>Kelola Data Buku</h3><p>Tambah, edit, dan hapus data buku.</p></div>
            <div class="feature-card"><h3>Kelola Anggota</h3><p>Kelola profil anggota perpustakaan.</p></div>
            <div class="feature-card"><h3>Peminjaman Buku</h3><p>Catat transaksi peminjaman dengan mudah.</p></div>
            <div class="feature-card"><h3>Pengembalian Buku</h3><p>Proses pengembalian dan perbarui stok secara otomatis.</p></div>
            <div class="feature-card"><h3>Laporan</h3><p>Lihat ringkasan semua transaksi peminjaman.</p></div>
        </div>
    </section>
    <footer class="landing-footer">
        <p>&copy; <?= date('Y') ?> Aplikasi Peminjaman Buku. Dibuat untuk XAMPP.</p>
    </footer>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>