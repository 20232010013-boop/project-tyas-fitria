<?php
$pageTitle = 'Pengembalian Buku';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $query = "SELECT id_buku FROM peminjaman WHERE id_peminjaman={$id} AND status='Dipinjam'";
    $row = mysqli_fetch_assoc(mysqli_query($conn, $query));
    if ($row) {
        mysqli_query($conn, "UPDATE peminjaman SET status='Dikembalikan' WHERE id_peminjaman={$id}");
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku={$row['id_buku']}");
    }
    header('Location: peminjaman.php');
    exit;
}
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Pengembalian Buku</h1>
                <p>Kelola buku yang sudah dikembalikan</p>
            </div>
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
                        $query = "SELECT p.*, a.nama_anggota, b.judul_buku FROM peminjaman p LEFT JOIN anggota a ON p.id_anggota = a.id_anggota LEFT JOIN buku b ON p.id_buku = b.id_buku WHERE p.status='Dipinjam' ORDER BY p.id_peminjaman DESC";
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
                                <a href="pengembalian.php?id=<?= $pinjam['id_peminjaman'] ?>" class="btn btn-action">Terima Pengembalian</a>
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