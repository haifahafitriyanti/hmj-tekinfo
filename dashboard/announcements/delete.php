<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$announcementModel = new Announcement();
$id = $_GET['id'] ?? 0;
$announcement = $announcementModel->find($id);

if (!$announcement) {
    setFlash('danger', 'Pengumuman tidak ditemukan');
    redirect('/dashboard/announcements');
}

if ($announcementModel->delete($id)) {
    Auth::logActivity('delete_announcement', 'Deleted announcement: ' . $announcement['title']);
    setFlash('success', 'Pengumuman berhasil dihapus');
} else {
    setFlash('danger', 'Gagal menghapus pengumuman');
}

redirect('/dashboard/announcements');
