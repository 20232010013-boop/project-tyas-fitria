<?php
require_once __DIR__ . '/../config/koneksi.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    mysqli_query($conn, "DELETE FROM buku WHERE id_buku={$id}");
}
header('Location: buku.php');
exit;
