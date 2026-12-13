<?php
// ---------- Session (dengan cookie yang lebih aman) ----------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

const KATEGORI   = ['Destinasi', 'Sejarah', 'Fasilitas', 'Tips Wisata'];
const UPLOAD_MAX = 2 * 1024 * 1024; // 2 MB

// ---------- Umum ----------
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function tanggal_id(?string $waktu): string
{
    if (!$waktu) {
        return '-';
    }
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
              'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($waktu);
    return date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
}

function flash_set(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function flash_tampil(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['tipe']) . '" role="alert">' . e($f['pesan']) . '</div>';
    }
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}

// ---------- Hak akses ----------
function is_admin(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['is_admin']);
}

// Dipanggil di awal setiap halaman admin; visitor dialihkan ke halaman login
function require_admin(): void
{
    if (!is_admin()) {
        redirect('login.php');
    }
}

// ---------- Upload gambar ----------
function upload_gambar(array $file, ?string &$error = null): ?string
{
    $kode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($kode === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($kode !== UPLOAD_ERR_OK) {
        $error = 'Upload gambar gagal. Coba lagi dengan file lain.';
        return null;
    }
    if ($file['size'] > UPLOAD_MAX) {
        $error = 'Ukuran gambar maksimal 2 MB.';
        return null;
    }
    $info = @getimagesize($file['tmp_name']);
    $peta = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = $info['mime'] ?? '';
    if (!isset($peta[$mime])) {
        $error = 'Format gambar harus JPG, PNG, atau WEBP.';
        return null;
    }
    $folder = __DIR__ . '/../uploads/';
    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        $error = 'Folder uploads tidak dapat dibuat.';
        return null;
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $peta[$mime]; // nama acak, bukan nama asli
    if (!move_uploaded_file($file['tmp_name'], $folder . $nama)) {
        $error = 'Gambar gagal disimpan di server.';
        return null;
    }
    return $nama;
}

function hapus_gambar(?string $nama): void
{
    if ($nama && preg_match('/^[a-f0-9]{16}\.(jpg|png|webp)$/', $nama)) {
        $path = __DIR__ . '/../uploads/' . $nama;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

// ---------- Validasi form informasi ----------
function bersihkan_informasi(array $post): array
{
    return [
        'judul'       => trim($post['judul'] ?? ''),
        'kategori'    => trim($post['kategori'] ?? ''),
        'ringkasan'   => trim($post['ringkasan'] ?? ''),
        'isi'         => trim($post['isi'] ?? ''),
        'kredit_foto' => trim($post['kredit_foto'] ?? ''),
        'status'      => trim($post['status'] ?? ''),
    ];
}

function validasi_informasi(array $d): array
{
    $err = [];
    $len = fn($s) => mb_strlen($s, 'UTF-8');
    if ($len($d['judul']) < 3 || $len($d['judul']) > 150) {
        $err[] = 'Judul harus 3–150 karakter.';
    }
    if (!in_array($d['kategori'], KATEGORI, true)) {
        $err[] = 'Kategori tidak valid.';
    }
    if ($len($d['ringkasan']) < 10 || $len($d['ringkasan']) > 255) {
        $err[] = 'Ringkasan harus 10–255 karakter.';
    }
    if ($len($d['isi']) < 20) {
        $err[] = 'Isi informasi minimal 20 karakter.';
    }
    if ($len($d['kredit_foto']) > 150) {
        $err[] = 'Kredit foto maksimal 150 karakter.';
    }
    if (!in_array($d['status'], ['publish', 'draft'], true)) {
        $err[] = 'Status tidak valid.';
    }
    return $err;
}

// ---------- Tampilan kartu informasi (dipakai beberapa halaman) ----------
function kartu_informasi(array $r): string
{
    $url = 'detail.php?id=' . (int) $r['id'];
    $gambar = $r['gambar']
        ? '<img src="uploads/' . e($r['gambar']) . '" alt="' . e($r['judul']) . '" loading="lazy">'
        : '<div class="card-placeholder" aria-hidden="true">' . e($r['kategori']) . '</div>';
    return '<article class="card">'
        . '<a class="card-media" href="' . $url . '">' . $gambar . '</a>'
        . '<div class="card-body">'
        . '<span class="tag">' . e($r['kategori']) . '</span>'
        . '<h3><a href="' . $url . '">' . e($r['judul']) . '</a></h3>'
        . '<p>' . e($r['ringkasan']) . '</p>'
        . '<a class="link-more" href="' . $url . '">Baca selengkapnya →</a>'
        . '</div></article>';
}
