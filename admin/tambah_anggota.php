<?php
$pageTitle = 'Tambah Anggota';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_anggota = mysqli_real_escape_string($conn, trim($_POST['nama_anggota']));
    $jenis_kelamin = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    $query = "INSERT INTO anggota (nama_anggota, jenis_kelamin, alamat, no_hp, email) VALUES ('{$nama_anggota}', '{$jenis_kelamin}', '{$alamat}', '{$no_hp}', '{$email}')";
    if (mysqli_query($conn, $query)) {
        header('Location: anggota.php');
        exit;
    } else {
        $message = 'Gagal menyimpan anggota. Silakan coba lagi.';
    }
}
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Tambah Anggota</h1>
                <p>Isi data anggota baru</p>
            </div>
        </div>
        <div class="form-card">
            <?php if ($message): ?>
                <div class="alert"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama_anggota">Nama Anggota</label>
                    <input type="text" name="nama_anggota" id="nama_anggota" required>
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" required></textarea>
                </div>
                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" name="no_hp" id="no_hp" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-action">Simpan</button>
                    <a href="anggota.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>