<?php
$pageTitle = 'Data Anggota';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Data Anggota</h1>
                <p>Kelola informasi anggota perpustakaan</p>
            </div>
            <a href="tambah_anggota.php" class="btn btn-action">Tambah Anggota</a>
        </div>
        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, 'SELECT * FROM anggota ORDER BY id_anggota DESC');
                        $no = 1;
                        while ($anggota = mysqli_fetch_assoc($result)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($anggota['nama_anggota']) ?></td>
                            <td><?= htmlspecialchars($anggota['jenis_kelamin']) ?></td>
                            <td><?= htmlspecialchars($anggota['alamat']) ?></td>
                            <td><?= htmlspecialchars($anggota['no_hp']) ?></td>
                            <td><?= htmlspecialchars($anggota['email']) ?></td>
                            <td>
                                <a href="edit_anggota.php?id=<?= $anggota['id_anggota'] ?>" class="btn btn-secondary">Edit</a>
                                <a href="hapus_anggota.php?id=<?= $anggota['id_anggota'] ?>" class="btn btn-danger btn-delete">Hapus</a>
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