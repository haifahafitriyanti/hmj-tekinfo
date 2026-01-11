<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$memberModel = new Member();
$id = $_GET['id'] ?? 0;
$member = $memberModel->find($id);

if (!$member) {
    setFlash('danger', 'Anggota tidak ditemukan');
    redirect('/dashboard/members');
}

// Delete photo if exists
if ($member['photo']) {
    deleteFile($member['photo'], 'uploads/members');
}

if ($memberModel->delete($id)) {
    Auth::logActivity('delete_member', 'Deleted member: ' . $member['name']);
    setFlash('success', 'Anggota berhasil dihapus');
} else {
    setFlash('danger', 'Gagal menghapus anggota');
}

redirect('/dashboard/members');
