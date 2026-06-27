<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Aplikasi Peminjaman Buku';
}
if (!isset($baseUrl)) {
    $baseUrl = '.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
    <script src="<?= $baseUrl ?>/assets/js/script.js" defer></script>
</head>
<body>
<div class="page-wrapper">
