<?php
$pageTitle = 'Peminjaman Buku';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Peminjaman Buku</h1>
                <p>Daftar transaksi peminjaman</p>
            </div>
            <a href="tambah_peminjaman.php" class="btn btn-action">Tambah Peminjaman</a>
        </div>
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT p.*, a.nama_anggota, b.judul_buku FROM peminjaman p LEFT JOIN anggota a ON p.id_anggota=a.id_anggota LEFT JOIN buku b ON p.id_buku=b.id_buku ORDER BY p.id_peminjaman DESC";
                        $result = mysqli_query($conn, $query);
                        $no = 1;
                        while ($pinjam = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($pinjam['nama_anggota']) ?></td>
                            <td><?= htmlspecialchars($pinjam['judul_buku']) ?></td>
                            <td><?= htmlspecialchars($pinjam['tanggal_pinjam']) ?></td>
                            <td><?= htmlspecialchars($pinjam['tanggal_kembali']) ?></td>
                            <td><?= htmlspecialchars($pinjam['status']) ?></td>
                            <td>
                                <?php if ($pinjam['status'] === 'Dipinjam'): ?>
                                    <a href="pengembalian.php?id=<?= $pinjam['id_peminjaman'] ?>" class="btn btn-secondary">Kembalikan</a>
                                <?php else: ?>
                                    <span class="btn btn-outline">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>