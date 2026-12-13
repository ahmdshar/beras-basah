<?php
require_once __DIR__ . '/includes/init.php';

$judulHalaman = 'Beranda';
$halaman = 'beranda';

// Gambar hero: letakkan assets/images/hero.jpg (atau .webp/.png). Jika tidak ada, dipakai latar gradien.
$hero = glob(__DIR__ . '/assets/images/hero.{jpg,jpeg,png,webp}', GLOB_BRACE);
$heroUrl = $hero ? 'assets/images/' . basename($hero[0]) : null;

$terbaru = $conn->query("SELECT id, judul, kategori, ringkasan, gambar FROM informasi WHERE status = 'publish' ORDER BY created_at DESC, id DESC LIMIT 3");

include __DIR__ . '/includes/header.php';
?>
<section class="hero" <?= $heroUrl ? 'style="background-image:url(\'' . e($heroUrl) . '\')"' : '' ?>>
    <div class="hero-caption">
        <p class="eyebrow">BONTANG · KALIMANTAN TIMUR</p>
        <h1>Pulau Beras Basah</h1>
        <p>Keindahan wisata di pesisir timur Kalimantan Timur.</p>
        <a class="btn" href="informasi.php">Jelajahi Informasi</a>
    </div>
</section>

<section class="content">
    <p class="eyebrow">SELAMAT DATANG</p>
    <h2>Mengenal Pulau Beras Basah</h2>
    <p>Pulau Beras Basah adalah destinasi wisata alam yang terletak di pesisir timur Kalimantan Timur. Pulau ini dikenal dengan keindahan alamnya yang belum terjamah, pasir putih, dan pemandangan laut yang memukau.</p>
    <p>Melalui website sederhana ini, pengunjung dapat mengenal gambaran pulau, melihat foto tempat, dan membaca cerita mengenai asal-usul pulau tersebut.</p>
</section>

<section class="content wide">
    <div class="section-head">
        <h2>Informasi Terbaru</h2>
        <a class="link-more" href="informasi.php">Lihat semua →</a>
    </div>
    <div class="card-grid">
        <?php if ($terbaru->num_rows === 0): ?>
            <p class="empty">Belum ada informasi yang dipublikasikan.</p>
        <?php endif; ?>
        <?php while ($r = $terbaru->fetch_assoc()) { echo kartu_informasi($r); } ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
