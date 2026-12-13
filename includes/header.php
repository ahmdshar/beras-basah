<?php
// Variabel opsional dari halaman: $judulHalaman, $deskripsi, $halaman
$judulHalaman = $judulHalaman ?? 'Pulau Beras Basah';
$deskripsi    = $deskripsi ?? 'Informasi wisata Pulau Beras Basah, Bontang, Kalimantan Timur.';
$halaman      = $halaman ?? '';
$menu = [
    'beranda'  => ['index.php', 'Beranda'],
    'informasi'=> ['informasi.php', 'Informasi'],
    'galeri'   => ['galeri.php', 'Galeri'],
    'sejarah'  => ['sejarah.php', 'Sejarah'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($deskripsi) ?>">
    <title><?= e($judulHalaman) ?> | Pulau Beras Basah</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>
<body>
<header class="site-header">
    <nav class="navbar" aria-label="Navigasi utama">
        <a href="index.php" class="logo">BERAS BASAH</a>
        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu">☰</button>
        <ul class="nav-menu" id="nav-menu">
            <?php foreach ($menu as $kunci => [$url, $label]): ?>
                <li><a href="<?= $url ?>" class="<?= $halaman === $kunci ? 'active' : '' ?>"><?= $label ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
<main>
