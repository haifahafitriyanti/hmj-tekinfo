<?php
$currentPage = 'attendance';
$pageTitle = 'Absensi Kegiatan';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

// Inisialisasi model
$eventModel = new Event();
$memberModel = new Member();
$attendanceModel = new Attendance();

// Ambil data kegiatan berdasarkan ID
$eventId = $_GET['id'] ?? 0;
$event = $eventModel->find($eventId);

if (!$event) {
    setFlash('danger', 'Kegiatan tidak ditemukan');
    redirect('/dashboard/attendance');
}

$breadcrumb = [
    ['title' => 'Absensi', 'url' => BASE_URL . '/dashboard/attendance'],
    ['title' => $event['title']]
];

// Handle form submission
// Handler untuk penyimpanan data absensi baru
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $memberId = (int)$_POST['member_id'];
    $status = $_POST['status'];
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Simpan data ke database
    if ($attendanceModel->record($eventId, $memberId, $status, $notes)) {
        setFlash('success', 'Absensi berhasil disimpan');
    } else {
        setFlash('danger', 'Gagal menyimpan absensi');
    }
    
    redirect('/dashboard/attendance/event.php?id=' . $eventId);
}

// Get attendance data
// Ambil data list absensi, anggota yang belum absen, dan statistik
$attendanceList = $attendanceModel->getByEvent($eventId);
$unmarkedMembers = $attendanceModel->getUnmarkedMembers($eventId);
$stats = $attendanceModel->getEventStats($eventId);

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Absensi: <?= htmlspecialchars($event['title']) ?></h1>
        <p class="page-subtitle">
            <i class="bi bi-calendar me-1"></i><?= formatDate($event['event_date']) ?>
            <span class="mx-2">|</span>
            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'TBA') ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/attendance" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-1">Total</p>
                    <h3 class="mb-0"><?= $stats['total'] ?? 0 ?></h3>
                </div>
                <div class="dashboard-card-icon primary"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-1">Hadir</p>
                    <h3 class="mb-0 text-success"><?= $stats['hadir'] ?? 0 ?></h3>
                </div>
                <div class="dashboard-card-icon success"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-1">Izin</p>
                    <h3 class="mb-0 text-warning"><?= $stats['izin'] ?? 0 ?></h3>
                </div>
                <div class="dashboard-card-icon warning"><i class="bi bi-exclamation-circle"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-1">Tidak Hadir</p>
                    <h3 class="mb-0 text-danger"><?= $stats['tidak_hadir'] ?? 0 ?></h3>
                </div>
                <div class="dashboard-card-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Add Attendance -->
    <?php if (!empty($unmarkedMembers)): ?>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-plus-circle text-primary me-2"></i>Tambah Absensi</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfField() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Anggota</label>
                        <select class="form-select" name="member_id" required>
                            <option value="">Pilih Anggota</option>
                            <?php foreach ($unmarkedMembers as $member): ?>
                                <option value="<?= $member['id'] ?>"><?= htmlspecialchars($member['name']) ?> (<?= $member['nim'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="tidak_hadir">Tidak Hadir</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="notes" rows="2" placeholder="Opsional"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Attendance List -->
    <div class="<?= !empty($unmarkedMembers) ? 'col-lg-8' : 'col-12' ?>">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-list-check text-primary me-2"></i>Daftar Absensi</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>NIM</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($attendanceList)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <span class="text-muted">Belum ada data absensi</span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($attendanceList as $attendance): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($attendance['photo']): ?>
                                                <img src="<?= UPLOAD_URL ?>/members/<?= $attendance['photo'] ?>" class="avatar" alt="">
                                            <?php else: ?>
                                                <div class="avatar avatar-placeholder"><?= strtoupper(substr($attendance['member_name'], 0, 1)) ?></div>
                                            <?php endif; ?>
                                            <strong><?= htmlspecialchars($attendance['member_name']) ?></strong>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($attendance['nim']) ?></td>
                                    <td><?= htmlspecialchars($attendance['division'] ?? '-') ?></td>
                                    <td><?= statusBadge($attendance['status']) ?></td>
                                    <td><small class="text-muted"><?= $attendance['check_in_time'] ? formatDate($attendance['check_in_time'], 'd F Y H:i') : '-' ?></small></td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-success" onclick="updateStatus(<?= $attendance['id'] ?>, 'hadir')" title="Hadir">
                                                <i class="bi bi-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" onclick="updateStatus(<?= $attendance['id'] ?>, 'izin')" title="Izin">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="updateStatus(<?= $attendance['id'] ?>, 'tidak_hadir')" title="Tidak Hadir">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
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

<?php 
$extraJs = '
<script>
function updateStatus(attendanceId, status) {
    if (confirm("Ubah status kehadiran?")) {
        window.location.href = "' . BASE_URL . '/dashboard/attendance/update.php?id=" + attendanceId + "&status=" + status + "&event=' . $eventId . '";
    }
}
</script>';
require_once __DIR__ . '/../../layouts/dashboard_footer.php'; 
?>
