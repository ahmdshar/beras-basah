<?php
$judulHalaman = $judulHalaman ?? 'Admin';
$halaman = $halaman ?? '';
$menuAdmin = [
    'dashboard' => ['index.php', 'Dashboard'],
    'informasi' => ['informasi.php', 'Kelola Informasi'],
    'tambah'    => ['informasi_tambah.php', 'Tambah Informasi'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($judulHalaman) ?> | Admin Beras Basah</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <script src="../assets/js/main.js" defer></script>
</head>
<body class="admin">
<aside class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <?php foreach ($menuAdmin as $kunci => [$url, $label]): ?>
            <li><a href="<?= $url ?>" class="<?= $halaman === $kunci ? 'active' : '' ?>"><?= $label ?></a></li>
        <?php endforeach; ?>
        <li><a href="../index.php" target="_blank" rel="noopener">Lihat Website ↗</a></li>
        <li>
            <form method="post" action="logout.php">
                <?= csrf_field() ?>
                <button type="submit" class="logout">Logout</button>
            </form>
        </li>
    </ul>
</aside>
<div class="main-content">
    <header class="topbar">
        <h1><?= e($judulHalaman) ?></h1>
        <span class="user">Halo, <?= e($_SESSION['nama_lengkap'] ?? 'Admin') ?></span>
    </header>
    <?php flash_tampil(); ?>
