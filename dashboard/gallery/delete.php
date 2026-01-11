<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$galleryModel = new Gallery();
$id = $_GET['id'] ?? 0;

if ($galleryModel->delete($id)) {
    Auth::logActivity('delete_gallery', 'Deleted gallery image');
    setFlash('success', 'Foto berhasil dihapus');
} else {
    setFlash('danger', 'Gagal menghapus foto');
}

redirect('/dashboard/gallery');
