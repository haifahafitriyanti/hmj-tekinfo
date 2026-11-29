<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Message.php';

if (!isAdmin()) {
    setFlash('error', 'Akses ditolak.');
    redirect('/dashboard');
}

$messageModel = new Message();
$messages = $messageModel->getAll();

$pageTitle = 'Pesan Pelanggan';
$currentPage = 'messages';
require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pesan Masuk</h1>
            <p class="text-muted mb-0">Kelola pesan dari halaman kontak</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Pengirim</th>
                            <th>Subjek</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($messages)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted"> Belum ada pesan masuk.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($messages as $msg): ?>
                                <tr class="<?= $msg['is_read'] ? '' : 'fw-bold bg-light bg-opacity-50' ?>">
                                    <td class="ps-4">
                                        <div><?= htmlspecialchars($msg['name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($msg['email']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($msg['subject'] ?: '(Tanpa Subjek)') ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></td>
                                    <td>
                                        <?php if ($msg['is_read']): ?>
                                            <span class="badge bg-secondary">Dibaca</span>
                                        <?php else: ?>
                                            <span class="badge bg-primary">Baru</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="view.php?id=<?= $msg['id'] ?>" class="btn btn-sm btn-outline-primary">Lihat</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
