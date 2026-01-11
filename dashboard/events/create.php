<?php
$currentPage = 'events';
$pageTitle = 'Tambah Kegiatan';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$breadcrumb = [
    ['title' => 'Kegiatan', 'url' => BASE_URL . '/dashboard/events'],
    ['title' => 'Tambah']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $eventModel = new Event();
    
    $title = sanitize($_POST['title'] ?? '');
    $description = $_POST['description'] ?? '';
    $eventDate = $_POST['event_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';
    $location = sanitize($_POST['location'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $maxParticipants = (int)($_POST['max_participants'] ?? 0);
    $status = $_POST['status'] ?? 'active';
    
    if (empty($title) || empty($eventDate)) {
        $error = 'Judul dan tanggal kegiatan harus diisi';
    } else {
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload = uploadFile($_FILES['image'], 'uploads/events');
            if ($upload['success']) {
                $image = $upload['filename'];
            } else {
                $error = $upload['message'];
            }
        }
        
        if (!$error) {
            $eventId = $eventModel->create([
                'title' => $title,
                'description' => $description,
                'event_date' => $eventDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'location' => $location,
                'category' => $category,
                'image' => $image,
                'max_participants' => $maxParticipants ?: null,
                'status' => $status,
                'created_by' => $_SESSION['user_id']
            ]);
            
            if ($eventId) {
                Auth::logActivity('create_event', 'Created event: ' . $title);
                setFlash('success', 'Kegiatan berhasil ditambahkan');
                redirect('/dashboard/events');
            } else {
                $error = 'Gagal menambahkan kegiatan';
            }
        }
    }
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Tambah Kegiatan Baru</h1>
    <p class="page-subtitle">Buat kegiatan atau event baru</p>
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
                            <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="event_date" value="<?= $_POST['event_date'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Waktu Mulai</label>
                            <input type="time" class="form-control" name="start_time" value="<?= $_POST['start_time'] ?? '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Waktu Selesai</label>
                            <input type="time" class="form-control" name="end_time" value="<?= $_POST['end_time'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="location" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="category">
                                <option value="">Pilih Kategori</option>
                                <option value="Seminar">Seminar</option>
                                <option value="Workshop">Workshop</option>
                                <option value="Rapat">Rapat</option>
                                <option value="Pelatihan">Pelatihan</option>
                                <option value="Kompetisi">Kompetisi</option>
                                <option value="Sosial">Sosial</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Maks. Peserta</label>
                            <input type="number" class="form-control" name="max_participants" min="0" value="<?= $_POST['max_participants'] ?? '' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="active">Aktif</option>
                                <option value="cancelled">Dibatalkan</option>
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
