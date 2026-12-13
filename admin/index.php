<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$judulHalaman = 'Dashboard';
$halaman = 'dashboard';

$total = (int) $conn->query('SELECT COUNT(*) FROM informasi')->fetch_row()[0];
$publish = (int) $conn->query("SELECT COUNT(*) FROM informasi WHERE status = 'publish'")->fetch_row()[0];
$draft = $total - $publish;
$foto = (int) $conn->query('SELECT COUNT(*) FROM informasi WHERE gambar IS NOT NULL')->fetch_row()[0];
$perKategori = $conn->query('SELECT kategori, COUNT(*) AS jml FROM informasi GROUP BY kategori ORDER BY kategori');
$terbaru = $conn->query('SELECT id, judul, kategori, status, updated_at FROM informasi ORDER BY updated_at DESC, id DESC LIMIT 5');

include __DIR__ . '/../includes/admin_header.php';
?>
<p class="muted">Anda berada di halaman dashboard utama.</p>

<section class="cards">
    <div class="card stat"><h3>Total Informasi</h3><p><?= $total ?></p></div>
    <div class="card stat"><h3>Dipublikasikan</h3><p><?= $publish ?></p></div>
    <div class="card stat"><h3>Draft</h3><p><?= $draft ?></p></div>
    <div class="card stat"><h3>Memiliki Foto</h3><p><?= $foto ?></p></div>
</section>

<section class="panel">
    <h2>Jumlah per Kategori</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Kategori</th><th>Jumlah</th></tr>
            <?php while ($k = $perKategori->fetch_assoc()): ?>
                <tr><td><?= e($k['kategori']) ?></td><td><?= (int) $k['jml'] ?></td></tr>
            <?php endwhile; ?>
        </table>
    </div>
</section>

<section class="panel">
    <h2>Terakhir Diperbarui</h2>
    <div class="table-wrap">
        <table>
            <tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Diperbarui</th><th>Aksi</th></tr>
            <?php while ($r = $terbaru->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['judul']) ?></td>
                    <td><?= e($r['kategori']) ?></td>
                    <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                    <td><?= e(tanggal_id($r['updated_at'])) ?></td>
                    <td><a href="informasi_edit.php?id=<?= (int) $r['id'] ?>">Edit</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
