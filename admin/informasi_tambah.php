<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$judulHalaman = 'Tambah Informasi';
$halaman = 'tambah';

$errors = [];
$data = ['judul' => '', 'kategori' => KATEGORI[0], 'ringkasan' => '', 'isi' => '',
         'kredit_foto' => '', 'status' => 'publish', 'gambar' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $data = array_merge($data, bersihkan_informasi($_POST));
        $errors = validasi_informasi($data);

        $namaGambar = null;
        if (!$errors) {
            $errGambar = null;
            $namaGambar = upload_gambar($_FILES['gambar'] ?? [], $errGambar);
            if ($errGambar) {
                $errors[] = $errGambar;
            }
        }

        if (!$errors) {
            $kredit = $data['kredit_foto'] !== '' ? $data['kredit_foto'] : null;
            $uid = (int) $_SESSION['user_id'];
            $stmt = $conn->prepare('INSERT INTO informasi (judul, kategori, ringkasan, isi, gambar, kredit_foto, status, created_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
            $stmt->bind_param('sssssssi', $data['judul'], $data['kategori'], $data['ringkasan'], $data['isi'], $namaGambar, $kredit, $data['status'], $uid);
            $stmt->execute();
            flash_set('success', 'Informasi berhasil ditambahkan.');
            redirect('informasi.php');
        }
    }
}

$judulTombol = 'Simpan';
include __DIR__ . '/../includes/admin_header.php';
include __DIR__ . '/../includes/form_informasi.php';
include __DIR__ . '/../includes/admin_footer.php';
