<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$userModel = new User();
$id = $_GET['id'] ?? 0;

if ($id == $_SESSION['user_id']) {
    setFlash('danger', 'Anda tidak dapat menghapus akun sendiri');
    redirect('/dashboard/users');
}

$user = $userModel->find($id);

if (!$user) {
    setFlash('danger', 'Pengguna tidak ditemukan');
    redirect('/dashboard/users');
}

if ($user['avatar']) {
    deleteFile($user['avatar'], 'uploads/avatars');
}

if ($userModel->delete($id)) {
    Auth::logActivity('delete_user', 'Deleted user: ' . $user['name']);
    setFlash('success', 'Pengguna berhasil dihapus');
} else {
    setFlash('danger', 'Gagal menghapus pengguna');
}

redirect('/dashboard/users');
