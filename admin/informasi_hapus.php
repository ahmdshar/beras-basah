<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

// Penghapusan hanya lewat POST + token CSRF (tidak bisa lewat tautan biasa)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    flash_set('error', 'Permintaan tidak valid.');
    redirect('informasi.php');
}

$id = (int) ($_POST['id'] ?? 0);
$stmt = $conn->prepare('SELECT gambar FROM informasi WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    flash_set('error', 'Data informasi tidak ditemukan.');
    redirect('informasi.php');
}

$stmt = $conn->prepare('DELETE FROM informasi WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
hapus_gambar($row['gambar']);

flash_set('success', 'Informasi berhasil dihapus.');
redirect('informasi.php');
