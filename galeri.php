<?php
require_once __DIR__ . '/includes/init.php';

$judulHalaman = 'Galeri';
$deskripsi = 'Galeri foto Pulau Beras Basah di Bontang.';
$halaman = 'galeri';

$hasil = $conn->query("SELECT id, judul, kategori, gambar, kredit_foto FROM informasi WHERE status = 'publish' AND gambar IS NOT NULL ORDER BY created_at DESC, id DESC");

include __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">GALERI FOTO</p>
    <h1>Potret Pulau Beras Basah</h1>
    <p>Foto-foto dari informasi yang dipublikasikan admin. Klik gambar untuk memperbesar.</p>
</section>

<section class="gallery content wide">
    <?php if ($hasil->num_rows === 0): ?>
        <p class="empty">Belum ada foto. Admin dapat menambahkan foto lewat menu Kelola Informasi.</p>
    <?php endif; ?>
    <?php while ($r = $hasil->fetch_assoc()): ?>
        <figure>
            <img src="uploads/<?= e($r['gambar']) ?>" alt="<?= e($r['judul']) ?>" loading="lazy">
            <figcaption>
                <a href="detail.php?id=<?= (int) $r['id'] ?>"><?= e($r['judul']) ?></a>
                <?php if ($r['kredit_foto']): ?><span class="photo-credit"> · Foto: <?= e($r['kredit_foto']) ?></span><?php endif; ?>
            </figcaption>
        </figure>
    <?php endwhile; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
