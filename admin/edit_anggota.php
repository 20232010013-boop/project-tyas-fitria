<?php
$pageTitle = 'Edit Anggota';
$baseUrl = '..';
require_once __DIR__ . '/../config/koneksi.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: anggota.php');
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_anggota = mysqli_real_escape_string($conn, trim($_POST['nama_anggota']));
    $jenis_kelamin = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $no_hp = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    $update = "UPDATE anggota SET nama_anggota='{$nama_anggota}', jenis_kelamin='{$jenis_kelamin}', alamat='{$alamat}', no_hp='{$no_hp}', email='{$email}' WHERE id_anggota={$id}";
    if (mysqli_query($conn, $update)) {
        header('Location: anggota.php');
        exit;
    } else {
        $message = 'Gagal memperbarui anggota. Silakan coba lagi.';
    }
}
$result = mysqli_query($conn, "SELECT * FROM anggota WHERE id_anggota={$id}");
$anggota = mysqli_fetch_assoc($result);
if (!$anggota) {
    header('Location: anggota.php');
    exit;
}
include __DIR__ . '/../partials/header.php';
?>
<div class="admin-layout">
    <?php include __DIR__ . '/../partials/sidebar.php'; ?>
    <main class="admin-content">
        <div class="page-header">
            <div>
                <h1>Edit Anggota</h1>
                <p>Perbarui data anggota</p>
            </div>
        </div>
        <div class="form-card">
            <?php if ($message): ?>
                <div class="alert"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama_anggota">Nama Anggota</label>
                    <input type="text" name="nama_anggota" id="nama_anggota" value="<?= htmlspecialchars($anggota['nama_anggota']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required>
                        <option value="Laki-laki" <?= $anggota['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= $anggota['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" required><?= htmlspecialchars($anggota['alamat']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="no_hp">No. HP</label>
                    <input type="text" name="no_hp" id="no_hp" value="<?= htmlspecialchars($anggota['no_hp']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= htmlspecialchars($anggota['email']) ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-action">Perbarui</button>
                    <a href="anggota.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>