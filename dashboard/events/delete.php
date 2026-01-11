<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$eventModel = new Event();
$id = $_GET['id'] ?? 0;
$event = $eventModel->find($id);

if (!$event) {
    setFlash('danger', 'Kegiatan tidak ditemukan');
    redirect('/dashboard/events');
}

if ($event['image']) {
    deleteFile($event['image'], 'uploads/events');
}

if ($eventModel->delete($id)) {
    Auth::logActivity('delete_event', 'Deleted event: ' . $event['title']);
    setFlash('success', 'Kegiatan berhasil dihapus');
} else {
    setFlash('danger', 'Gagal menghapus kegiatan');
}

redirect('/dashboard/events');
