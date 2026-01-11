<?php
$currentPage = 'announcements';
$pageTitle = 'Edit Pengumuman';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$announcementModel = new Announcement();
$id = $_GET['id'] ?? 0;
$announcement = $announcementModel->find($id);

if (!$announcement) {
    setFlash('danger', 'Pengumuman tidak ditemukan');
    redirect('/dashboard/announcements');
}

$breadcrumb = [
    ['title' => 'Pengumuman', 'url' => BASE_URL . '/dashboard/announcements'],
    ['title' => 'Edit']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $title = sanitize($_POST['title'] ?? '');
    $content = $_POST['content'] ?? '';
    $status = $_POST['status'] ?? 'published';
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;
    
    if (empty($title) || empty($content)) {
        $error = 'Judul dan konten harus diisi';
    } else {
        if ($announcementModel->update($id, [
            'title' => $title,
            'content' => $content,
            'status' => $status,
            'is_pinned' => $isPinned
        ])) {
            Auth::logActivity('update_announcement', 'Updated announcement: ' . $title);
            setFlash('success', 'Pengumuman berhasil diperbarui');
            redirect('/dashboard/announcements');
        } else {
            $error = 'Gagal memperbarui pengumuman';
        }
    }
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Edit Pengumuman</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <?= csrfField() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($announcement['title']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Konten <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="content" rows="8" required><?= htmlspecialchars($announcement['content']) ?></textarea>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="published" <?= $announcement['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="draft" <?= $announcement['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_pinned" name="is_pinned" <?= $announcement['is_pinned'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_pinned">
                                    <i class="bi bi-pin me-1"></i>Pin pengumuman ini
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="<?= BASE_URL ?>/dashboard/announcements" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
