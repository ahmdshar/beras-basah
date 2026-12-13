<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$judulHalaman = 'Edit Informasi';
$halaman = 'informasi';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM informasi WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    flash_set('error', 'Data informasi tidak ditemukan.');
    redirect('informasi.php');
}

$gambarLama = $data['gambar'];
$data['kredit_foto'] = $data['kredit_foto'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $data = array_merge($data, bersihkan_informasi($_POST));
        $errors = validasi_informasi($data);

        $gambarBaru = null;
        if (!$errors) {
            $errGambar = null;
            $gambarBaru = upload_gambar($_FILES['gambar'] ?? [], $errGambar);
            if ($errGambar) {
                $errors[] = $errGambar;
            }
        }

        if (!$errors) {
            $gambarSimpan = $gambarBaru ?? $gambarLama;
            $kredit = $data['kredit_foto'] !== '' ? $data['kredit_foto'] : null;
            $stmt = $conn->prepare('UPDATE informasi SET judul = ?, kategori = ?, ringkasan = ?, isi = ?, gambar = ?, kredit_foto = ?, status = ?, updated_at = NOW() WHERE id = ?');
            $stmt->bind_param('sssssssi', $data['judul'], $data['kategori'], $data['ringkasan'], $data['isi'], $gambarSimpan, $kredit, $data['status'], $id);
            $stmt->execute();
            if ($gambarBaru) {
                hapus_gambar($gambarLama); // buang file lama setelah data tersimpan
            }
            flash_set('success', 'Informasi berhasil diperbarui.');
            redirect('informasi.php');
        }
    }
}

$data['gambar'] = $gambarLama;
$judulTombol = 'Perbarui';
include __DIR__ . '/../includes/admin_header.php';
include __DIR__ . '/../includes/form_informasi.php';
include __DIR__ . '/../includes/admin_footer.php';
