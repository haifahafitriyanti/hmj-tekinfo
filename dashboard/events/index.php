<?php
$currentPage = 'events';
$pageTitle = 'Data Kegiatan';
$breadcrumb = [['title' => 'Kegiatan']];

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$eventModel = new Event();
$result = $eventModel->paginate(
    isset($_GET['page']) ? (int)$_GET['page'] : 1,
    10,
    $_GET['search'] ?? '',
    $_GET['status'] ?? ''
);

$events = $result['data'];
$totalPages = $result['total_pages'];
$page = $result['current_page'];

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Data Kegiatan</h1>
        <p class="page-subtitle">Kelola kegiatan dan event HMJTKINFO</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/events/create.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kegiatan
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" class="form-control" name="search" placeholder="Cari kegiatan..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="completed" <?= ($_GET['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Selesai</option>
                    <option value="cancelled" <?= ($_GET['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="bi bi-calendar-x display-4 text-muted d-block mb-2"></i>
                            <span class="text-muted">Tidak ada kegiatan</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($event['title']) ?></strong>
                                <br><small class="text-muted"><?= htmlspecialchars($event['category'] ?? '-') ?></small>
                            </td>
                            <td><?= formatDate($event['event_date']) ?></td>
                            <td><?= formatTime($event['start_time']) ?> - <?= formatTime($event['end_time']) ?></td>
                            <td><?= htmlspecialchars($event['location'] ?? 'TBA') ?></td>
                            <td>
                                <?php
                                $eventStatus = $eventModel->getEventStatus($event['event_date']);
                                echo statusBadge($event['status'] === 'cancelled' ? 'cancelled' : $eventStatus);
                                ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/dashboard/attendance/event.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-outline-success" title="Absensi">
                                        <i class="bi bi-clipboard-check"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/dashboard/events/edit.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/dashboard/events/delete.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirmDelete()">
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

<?php if ($totalPages > 1): ?>
    <div class="mt-4"><?= generatePagination($page, $totalPages, BASE_URL . '/dashboard/events') ?></div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
