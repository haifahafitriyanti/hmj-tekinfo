<?php
$currentPage = 'events';
$pageTitle = 'Edit Kegiatan';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$eventModel = new Event();
$id = $_GET['id'] ?? 0;
$event = $eventModel->find($id);

if (!$event) {
    setFlash('danger', 'Kegiatan tidak ditemukan');
    redirect('/dashboard/events');
}

$breadcrumb = [
    ['title' => 'Kegiatan', 'url' => BASE_URL . '/dashboard/events'],
    ['title' => 'Edit']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $data = [
        'title' => sanitize($_POST['title'] ?? ''),
        'description' => $_POST['description'] ?? '',
        'event_date' => $_POST['event_date'] ?? '',
        'start_time' => $_POST['start_time'] ?? '',
        'end_time' => $_POST['end_time'] ?? '',
        'location' => sanitize($_POST['location'] ?? ''),
        'category' => sanitize($_POST['category'] ?? ''),
        'max_participants' => (int)($_POST['max_participants'] ?? 0) ?: null,
        'status' => $_POST['status'] ?? 'active'
    ];
    
    if (empty($data['title']) || empty($data['event_date'])) {
        $error = 'Judul dan tanggal harus diisi';
    } else {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload = uploadFile($_FILES['image'], 'uploads/events');
            if ($upload['success']) {
                if ($event['image']) deleteFile($event['image'], 'uploads/events');
                $data['image'] = $upload['filename'];
            } else {
                $error = $upload['message'];
            }
        }
        
        if (!$error) {
            if ($eventModel->update($id, $data)) {
                Auth::logActivity('update_event', 'Updated event: ' . $data['title']);
                setFlash('success', 'Kegiatan berhasil diperbarui');
                redirect('/dashboard/events');
            } else {
                $error = 'Gagal memperbarui kegiatan';
            }
        }
    }
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Edit Kegiatan</h1>
    <p class="page-subtitle">Perbarui informasi kegiatan</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Judul Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($event['title']) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="event_date" value="<?= $event['event_date'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Waktu Mulai</label>
                            <input type="time" class="form-control" name="start_time" value="<?= $event['start_time'] ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Waktu Selesai</label>
                            <input type="time" class="form-control" name="end_time" value="<?= $event['end_time'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="location" value="<?= htmlspecialchars($event['location'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="category">
                                <option value="">Pilih Kategori</option>
                                <?php foreach (['Seminar', 'Workshop', 'Rapat', 'Pelatihan', 'Kompetisi', 'Sosial', 'Lainnya'] as $cat): ?>
                                    <option value="<?= $cat ?>" <?= $event['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gambar</label>
                            <?php if ($event['image']): ?>
                                <div class="mb-2">
                                    <img src="<?= ASSETS_URL ?>/uploads/events/<?= $event['image'] ?>" class="img-thumbnail" style="max-height: 100px;" alt="">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Maks. Peserta</label>
                            <input type="number" class="form-control" name="max_participants" value="<?= $event['max_participants'] ?? '' ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="active" <?= $event['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
                                <option value="completed" <?= $event['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option>
                                <option value="cancelled" <?= $event['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="<?= BASE_URL ?>/dashboard/events" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
