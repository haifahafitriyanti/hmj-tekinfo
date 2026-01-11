<?php
$currentPage = 'announcements';
$pageTitle = 'Pengumuman';
$breadcrumb = [['title' => 'Pengumuman']];

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$announcementModel = new Announcement();
$announcements = $announcementModel->getAll();

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Pengumuman</h1>
        <p class="page-subtitle">Kelola pengumuman untuk anggota</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/announcements/create.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pengumuman
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Penyusun</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($announcements)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="bi bi-megaphone display-4 text-muted d-block mb-2"></i>
                            <span class="text-muted">Belum ada pengumuman</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($announcements as $ann): ?>
                        <tr>
                            <td>
                                <?php if ($ann['is_pinned']): ?>
                                    <i class="bi bi-pin-fill text-warning me-1"></i>
                                <?php endif; ?>
                                <strong><?= htmlspecialchars($ann['title']) ?></strong>
                                <br><small class="text-muted"><?= truncate(strip_tags($ann['content']), 80) ?></small>
                            </td>
                            <td>
                                <?php if ($ann['status'] === 'published'): ?>
                                    <span class="badge bg-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($ann['author_name'] ?? '-') ?></td>
                            <td><?= formatDate($ann['created_at']) ?></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/dashboard/announcements/edit.php?id=<?= $ann['id'] ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/dashboard/announcements/delete.php?id=<?= $ann['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete()">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
