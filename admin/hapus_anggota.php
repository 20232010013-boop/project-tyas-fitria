<?php
require_once __DIR__ . '/../config/koneksi.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota={$id}");
}
header('Location: anggota.php');
exit;
