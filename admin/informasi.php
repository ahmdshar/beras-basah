<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$judulHalaman = 'Kelola Informasi';
$halaman = 'informasi';

$q = mb_substr(trim($_GET['q'] ?? ''), 0, 60, 'UTF-8');
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $conn->prepare('SELECT id, judul, kategori, status, gambar, updated_at FROM informasi WHERE judul LIKE ? OR kategori LIKE ? ORDER BY updated_at DESC, id DESC');
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $hasil = $stmt->get_result();
} else {
    $hasil = $conn->query('SELECT id, judul, kategori, status, gambar, updated_at FROM informasi ORDER BY updated_at DESC, id DESC');
}

include __DIR__ . '/../includes/admin_header.php';
?>
<div class="toolbar">
    <form method="get" class="inline-form">
        <label class="sr-only" for="q">Cari</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari judul / kategori..." maxlength="60">
        <button type="submit" class="btn btn-light">Cari</button>
    </form>
    <a class="btn" href="informasi_tambah.php">+ Tambah Informasi</a>
</div>

<div class="panel">
    <div class="table-wrap">
        <table>
            <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Foto</th><th>Diperbarui</th><th>Aksi</th></tr>
            <?php $no = 1; while ($r = $hasil->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($r['judul']) ?></td>
                    <td><?= e($r['kategori']) ?></td>
                    <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                    <td><?= $r['gambar'] ? 'Ada' : '-' ?></td>
                    <td><?= e(tanggal_id($r['updated_at'])) ?></td>
                    <td class="aksi">
                        <a href="informasi_edit.php?id=<?= (int) $r['id'] ?>">Edit</a>
                        <form method="post" action="informasi_hapus.php" data-confirm="Yakin ingin menghapus informasi ini?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <button type="submit" class="link-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($no === 1): ?>
                <tr><td colspan="7" class="empty">Belum ada data.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
