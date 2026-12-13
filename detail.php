<?php
require_once __DIR__ . '/includes/init.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM informasi WHERE id = ? AND status = 'publish' LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

$halaman = 'informasi';
if (!$data) {
    http_response_code(404);
    $judulHalaman = 'Tidak ditemukan';
    include __DIR__ . '/includes/header.php';
    echo '<section class="content"><h1>Informasi tidak ditemukan</h1><p>Informasi yang Anda cari tidak ada atau belum dipublikasikan.</p><a class="btn" href="informasi.php">Kembali ke daftar</a></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$judulHalaman = $data['judul'];
$deskripsi = $data['ringkasan'];

// Informasi terkait (kategori sama)
$stmt = $conn->prepare("SELECT id, judul, kategori, ringkasan, gambar FROM informasi WHERE status = 'publish' AND kategori = ? AND id <> ? ORDER BY created_at DESC LIMIT 3");
$stmt->bind_param('si', $data['kategori'], $id);
$stmt->execute();
$terkait = $stmt->get_result();

include __DIR__ . '/includes/header.php';
?>
<article class="content">
    <p class="eyebrow"><?= e(strtoupper($data['kategori'])) ?></p>
    <h1 class="detail-title"><?= e($data['judul']) ?></h1>
    <p class="meta">Dipublikasikan <?= e(tanggal_id($data['created_at'])) ?></p>

    <?php if ($data['gambar']): ?>
        <img class="content-photo" src="uploads/<?= e($data['gambar']) ?>" alt="<?= e($data['judul']) ?>">
        <?php if ($data['kredit_foto']): ?>
            <p class="photo-credit">Foto: <?= e($data['kredit_foto']) ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="isi"><?= nl2br(e($data['isi'])) ?></div>
    <p><a class="link-more" href="informasi.php">← Kembali ke daftar informasi</a></p>
</article>

<?php if ($terkait->num_rows > 0): ?>
<section class="content wide">
    <h2>Informasi Terkait</h2>
    <div class="card-grid">
        <?php while ($r = $terkait->fetch_assoc()) { echo kartu_informasi($r); } ?>
    </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
