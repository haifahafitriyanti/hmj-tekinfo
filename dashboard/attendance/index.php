<?php
$currentPage = 'attendance';
$pageTitle = 'Absensi';
$breadcrumb = [['title' => 'Absensi']];

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$eventModel = new Event();
$events = $eventModel->getAll(20);

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Manajemen Absensi</h1>
    <p class="page-subtitle">Kelola absensi anggota pada setiap kegiatan</p>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0">Pilih Kegiatan untuk Kelola Absensi</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Kehadiran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="bi bi-calendar-x display-4 text-muted d-block mb-2"></i>
                            <span class="text-muted">Belum ada kegiatan</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($events as $event): 
                        $stats = $eventModel->getAttendanceStats($event['id']);
                    ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($event['title']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($event['category'] ?? '-') ?></small>
                            </td>
                            <td><?= formatDate($event['event_date']) ?></td>
                            <td><?= htmlspecialchars($event['location'] ?? 'TBA') ?></td>
                            <td>
                                <?php if ($stats['total'] > 0): ?>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-success"><?= $stats['hadir'] ?> Hadir</span>
                                        <span class="badge bg-warning"><?= $stats['izin'] ?> Izin</span>
                                        <span class="badge bg-danger"><?= $stats['tidak_hadir'] ?> Tidak Hadir</span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Belum ada data</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>/dashboard/attendance/event.php?id=<?= $event['id'] ?>" class="btn btn-primary btn-sm">
                                    <i class="bi bi-clipboard-check me-1"></i>Kelola Absensi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
