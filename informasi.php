<?php
require_once __DIR__ . '/includes/init.php';

$judulHalaman = 'Informasi';
$halaman = 'informasi';

$perHalaman = 6;
$kategori = $_GET['kategori'] ?? '';
if (!in_array($kategori, KATEGORI, true)) {
    $kategori = '';
}
$q = trim($_GET['q'] ?? '');
$q = mb_substr($q, 0, 60, 'UTF-8');
$hal = max(1, (int) ($_GET['hal'] ?? 1));

// Susun kondisi secara dinamis, tetap memakai prepared statement
$where = ["status = 'publish'"];
$tipe = '';
$param = [];
if ($kategori !== '') {
    $where[] = 'kategori = ?';
    $tipe .= 's';
    $param[] = $kategori;
}
if ($q !== '') {
    $where[] = '(judul LIKE ? OR ringkasan LIKE ?)';
    $tipe .= 'ss';
    $like = '%' . $q . '%';
    array_push($param, $like, $like);
}
$sqlWhere = implode(' AND ', $where);

$stmt = $conn->prepare("SELECT COUNT(*) FROM informasi WHERE $sqlWhere");
if ($param) {
    $stmt->bind_param($tipe, ...$param);
}
$stmt->execute();
$total = (int) $stmt->get_result()->fetch_row()[0];
$jumlahHal = max(1, (int) ceil($total / $perHalaman));
$hal = min($hal, $jumlahHal);
$offset = ($hal - 1) * $perHalaman;

$stmt = $conn->prepare("SELECT id, judul, kategori, ringkasan, gambar FROM informasi WHERE $sqlWhere ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?");
$tipe2 = $tipe . 'ii';
$param2 = array_merge($param, [$perHalaman, $offset]);
$stmt->bind_param($tipe2, ...$param2);
$stmt->execute();
$hasil = $stmt->get_result();

function url_halaman(array $tambah): string
{
    global $kategori, $q;
    $p = array_filter(['kategori' => $kategori, 'q' => $q], fn($v) => $v !== '');
    return 'informasi.php?' . http_build_query(array_merge($p, $tambah));
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <p class="eyebrow">DAFTAR INFORMASI</p>
    <h1>Informasi Pulau Beras Basah</h1>
    <p>Destinasi, sejarah, dan hal lain yang perlu Anda ketahui.</p>
</section>

<section class="content wide">
    <form class="filter" method="get" action="informasi.php">
        <label class="sr-only" for="q">Cari informasi</label>
        <input type="search" id="q" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau ringkasan..." maxlength="60">
        <label class="sr-only" for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <option value="">Semua kategori</option>
            <?php foreach (KATEGORI as $k): ?>
                <option value="<?= e($k) ?>" <?= $k === $kategori ? 'selected' : '' ?>><?= e($k) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Terapkan</button>
    </form>

    <p class="result-info"><?= $total ?> informasi ditemukan</p>

    <div class="card-grid">
        <?php if ($total === 0): ?>
            <p class="empty">Tidak ada informasi yang cocok dengan pencarian Anda.</p>
        <?php endif; ?>
        <?php while ($r = $hasil->fetch_assoc()) { echo kartu_informasi($r); } ?>
    </div>

    <?php if ($jumlahHal > 1): ?>
        <nav class="pagination" aria-label="Halaman">
            <?php for ($i = 1; $i <= $jumlahHal; $i++): ?>
                <a href="<?= e(url_halaman(['hal' => $i])) ?>" class="<?= $i === $hal ? 'current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
