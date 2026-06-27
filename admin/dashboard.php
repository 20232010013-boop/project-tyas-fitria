<?php
$pageTitle = 'Dashboard Admin';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Ringkasan data dan transaksi peminjaman</p>
            </div>
        </div>
        <?php
        $totalBuku = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) as total FROM buku'))['total'] ?? 0;
        $totalAnggota = mysqli_fetch_assoc(mysqli_query($conn, 'SELECT COUNT(*) as total FROM anggota'))['total'] ?? 0;
        $totalDipinjam = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dipinjam'"))['total'] ?? 0;
        $totalDikembalikan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dikembalikan'"))['total'] ?? 0;
        ?>
        <div class="card-grid">
            <div class="stat-card">
                <h3>Total Buku</h3>
                <p><?= $totalBuku ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Anggota</h3>
                <p><?= $totalAnggota ?></p>
            </div>
            <div class="stat-card">
                <h3>Buku Dipinjam</h3>
                <p><?= $totalDipinjam ?></p>
            </div>
            <div class="stat-card">
                <h3>Transaksi Dikembalikan</h3>
                <p><?= $totalDikembalikan ?></p>
            </div>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>