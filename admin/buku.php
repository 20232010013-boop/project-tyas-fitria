<?php
$pageTitle = 'Data Buku';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Data Buku</h1>
                <p>Kelola koleksi buku perpustakaan</p>
            </div>
            <a href="tambah_buku.php" class="btn btn-action">Tambah Buku</a>
        </div>
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, 'SELECT * FROM buku ORDER BY id_buku DESC');
                        $no = 1;
                        while ($buku = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($buku['kode_buku']) ?></td>
                            <td><?= htmlspecialchars($buku['judul_buku']) ?></td>
                            <td><?= htmlspecialchars($buku['penulis']) ?></td>
                            <td><?= htmlspecialchars($buku['penerbit']) ?></td>
                            <td><?= htmlspecialchars($buku['tahun_terbit']) ?></td>
                            <td><?= htmlspecialchars($buku['kategori']) ?></td>
                            <td><?= htmlspecialchars($buku['stok']) ?></td>
                            <td>
                                <a href="edit_buku.php?id=<?= $buku['id_buku'] ?>" class="btn btn-secondary">Edit</a>
                                <a href="hapus_buku.php?id=<?= $buku['id_buku'] ?>" class="btn btn-danger btn-delete">Hapus</a>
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