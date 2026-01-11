<?php
$currentPage = 'gallery';
$pageTitle = 'Galeri';
$breadcrumb = [['title' => 'Galeri']];

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$galleryModel = new Gallery();
$eventModel = new Event();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $eventId = (int)($_POST['event_id'] ?? 0);
    $caption = sanitize($_POST['caption'] ?? '');
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload = uploadFile($_FILES['image'], 'uploads/gallery');
        if ($upload['success']) {
            $id = $galleryModel->create([
                'event_id' => $eventId ?: null,
                'image' => $upload['filename'],
                'caption' => $caption,
                'created_by' => $_SESSION['user_id']
            ]);
            
            if ($id) {
                Auth::logActivity('upload_gallery', 'Uploaded gallery image');
                setFlash('success', 'Foto berhasil diupload');
            } else {
                $error = 'Gagal menyimpan foto';
            }
        } else {
            $error = $upload['message'];
        }
    } else {
        $error = 'Pilih foto untuk diupload';
    }
    
    redirect('/dashboard/gallery');
}

$galleries = $galleryModel->getAll();
$events = $eventModel->getAll();

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Galeri</h1>
        <p class="page-subtitle">Kelola dokumentasi foto kegiatan</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="bi bi-upload me-1"></i>Upload Foto
    </button>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($galleries)): ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-images"></i></div>
                <h4 class="empty-state-title">Belum Ada Foto</h4>
                <p class="empty-state-text">Upload foto dokumentasi kegiatan</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($galleries as $gallery): ?>
                    <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="<?= ASSETS_URL ?>/uploads/gallery/<?= $gallery['image'] ?>" class="card-img-top" style="height: 150px; object-fit: cover;" alt="">
                            <div class="card-body p-2">
                                <small class="text-muted d-block text-truncate"><?= htmlspecialchars($gallery['caption'] ?? 'No caption') ?></small>
                                <a href="<?= BASE_URL ?>/dashboard/gallery/delete.php?id=<?= $gallery['id'] ?>" class="btn btn-sm btn-outline-danger mt-2 w-100" onclick="return confirmDelete()">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Upload Foto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Foto <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="image" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kegiatan</label>
                        <select class="form-select" name="event_id">
                            <option value="">Pilih Kegiatan (Opsional)</option>
                            <?php foreach ($events as $event): ?>
                                <option value="<?= $event['id'] ?>"><?= htmlspecialchars($event['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Caption</label>
                        <input type="text" class="form-control" name="caption" placeholder="Deskripsi foto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
