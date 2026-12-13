<?php
require_once __DIR__ . '/includes/init.php';

$judulHalaman = 'Sejarah';
$deskripsi = 'Cerita rakyat dan sejarah Pulau Beras Basah, Bontang.';
$halaman = 'sejarah';

$hasil = $conn->query("SELECT id, judul, isi, gambar, kredit_foto FROM informasi WHERE status = 'publish' AND kategori = 'Sejarah' ORDER BY id ASC");

include __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">CERITA DAN ASAL-USUL</p>
    <h1>Sejarah Pulau Beras Basah</h1>
    <p>Mengenal cerita yang berkembang di masyarakat tentang nama Pulau Beras Basah.</p>
</section>

<article class="content">
    <?php if ($hasil->num_rows === 0): ?>
        <p class="empty">Belum ada informasi sejarah yang dipublikasikan.</p>
    <?php endif; ?>
    <?php while ($r = $hasil->fetch_assoc()): ?>
        <?php if ($r['gambar']): ?>
            <img class="content-photo" src="uploads/<?= e($r['gambar']) ?>" alt="<?= e($r['judul']) ?>">
            <?php if ($r['kredit_foto']): ?><p class="photo-credit">Foto: <?= e($r['kredit_foto']) ?></p><?php endif; ?>
        <?php endif; ?>
        <h2><?= e($r['judul']) ?></h2>
        <div class="isi"><?= nl2br(e($r['isi'])) ?></div>
    <?php endwhile; ?>

    <div class="source-note">
        <strong>Sumber bacaan:</strong>
        <p><a href="https://dispar.kaltimprov.go.id/wp-content/uploads/2024/07/BUKU-DATIN-PAR-2023.pdf" target="_blank" rel="noopener noreferrer">Dinas Pariwisata Provinsi Kalimantan Timur, Buku Data Informasi Pariwisata Kalimantan Timur 2023, halaman 88–89.</a></p>
        <p><a href="https://bontangpost.id/beras-basah-segajah-dan-gelembung-abadi/" target="_blank" rel="noopener noreferrer">Bontang Post, “Beras Basah, Segajah, dan Gelembung Abadi”, 12 Oktober 2018.</a></p>
    </div>
</article>
<?php include __DIR__ . '/includes/footer.php'; ?>
