<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Message.php';

if (!isAdmin()) {
    setFlash('error', 'Akses ditolak.');
    redirect('/dashboard');
}

$id = $_GET['id'] ?? 0;
$messageModel = new Message();
$message = $messageModel->find($id);

if (!$message) {
    setFlash('error', 'Pesan tidak ditemukan.');
    redirect('/dashboard/messages');
}

// Tandai sebagai dibaca
if (!$message['is_read']) {
    $messageModel->markAsRead($id);
}

// Handle delete
if (isset($_POST['delete'])) {
    if ($messageModel->delete($id)) {
        setFlash('success', 'Pesan berhasil dihapus.');
        redirect('/dashboard/messages');
    }
}

$pageTitle = 'Detail Pesan';
$breadcrumb = [
    ['title' => 'Pesan', 'url' => BASE_URL . '/dashboard/messages'],
    ['title' => 'Detail']
];
require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pesan dari <?= htmlspecialchars($message['name']) ?></h5>
                <form method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                    <button type="submit" name="delete" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3 text-muted small text-uppercase">Pengirim</div>
                    <div class="col-md-9 fw-bold">
                        <?= htmlspecialchars($message['name']) ?> 
                        <span class="text-muted fw-normal">&lt;<?= htmlspecialchars($message['email']) ?>&gt;</span>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-3 text-muted small text-uppercase">Subjek</div>
                    <div class="col-md-9 fw-bold"><?= htmlspecialchars($message['subject'] ?: '(Tanpa Subjek)') ?></div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-3 text-muted small text-uppercase">Tanggal</div>
                    <div class="col-md-9"><?= date('d F Y, H:i', strtotime($message['created_at'])) ?></div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12 text-muted small text-uppercase mb-2">Pesan:</div>
                    <div class="col-12 bg-light p-4 rounded text-dark" style="white-space: pre-wrap;"><?= htmlspecialchars($message['message']) ?></div>
                </div>
                <div class="mt-4 pt-3 border-top">
                    
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
