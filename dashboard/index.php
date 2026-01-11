<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';

require_once __DIR__ . '/../config/config.php';

$userModel = new User();
$memberModel = new Member();
$eventModel = new Event();
$attendanceModel = new Attendance();
$announcementModel = new Announcement();

// Stats
$totalUsers = $userModel->count();
$totalMembers = $memberModel->count('active');
$totalEvents = $eventModel->count();
$attendanceRate = $attendanceModel->getOverallRate();

// Recent data
$upcomingEvents = $eventModel->getUpcoming(5);
$recentMembers = $memberModel->getAll(5);
$announcements = $announcementModel->getPublished(5);

require_once __DIR__ . '/../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang kembali, <?= htmlspecialchars(getCurrentUser()['name']) ?>!</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Total Pengguna</p>
                    <h3 class="mb-0"><?= $totalUsers ?></h3>
                </div>
                <div class="dashboard-card-icon primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= BASE_URL ?>/dashboard/users" class="text-primary text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Anggota Aktif</p>
                    <h3 class="mb-0"><?= $totalMembers ?></h3>
                </div>
                <div class="dashboard-card-icon success">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= BASE_URL ?>/dashboard/members" class="text-success text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Total Kegiatan</p>
                    <h3 class="mb-0"><?= $totalEvents ?></h3>
                </div>
                <div class="dashboard-card-icon info">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= BASE_URL ?>/dashboard/events" class="text-info text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Tingkat Kehadiran</p>
                    <h3 class="mb-0"><?= $attendanceRate ?>%</h3>
                </div>
                <div class="dashboard-card-icon warning">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
            <div class="mt-3">
                <a href="<?= BASE_URL ?>/dashboard/attendance" class="text-warning text-decoration-none small">
                    Lihat Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Upcoming Events -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar-event text-primary me-2"></i>Kegiatan Mendatang</h5>
                <a href="<?= BASE_URL ?>/dashboard/events" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php if (empty($upcomingEvents)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x display-4 text-muted"></i>
                        <p class="text-muted mt-2">Tidak ada kegiatan mendatang</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kegiatan</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Lokasi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcomingEvents as $event): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($event['title']) ?></strong>
                                            <br><small class="text-muted"><?= htmlspecialchars($event['category'] ?? '-') ?></small>
                                        </td>
                                        <td><?= formatDate($event['event_date']) ?></td>
                                        <td><?= formatTime($event['start_time']) ?></td>
                                        <td><?= htmlspecialchars($event['location'] ?? 'TBA') ?></td>
                                        <td><?= statusBadge('upcoming') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning text-primary me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <?php if (isAdmin()): ?>
                        <a href="<?= BASE_URL ?>/dashboard/members/create.php" class="btn btn-outline-primary text-start">
                            <i class="bi bi-person-plus me-2"></i>Tambah Anggota Baru
                        </a>
                        <a href="<?= BASE_URL ?>/dashboard/events/create.php" class="btn btn-outline-primary text-start">
                            <i class="bi bi-calendar-plus me-2"></i>Buat Kegiatan Baru
                        </a>
                        <a href="<?= BASE_URL ?>/dashboard/announcements/create.php" class="btn btn-outline-primary text-start">
                            <i class="bi bi-megaphone me-2"></i>Buat Pengumuman
                        </a>
                        <a href="<?= BASE_URL ?>/dashboard/attendance" class="btn btn-outline-primary text-start">
                            <i class="bi bi-clipboard-check me-2"></i>Kelola Absensi
                        </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/dashboard/profile.php" class="btn btn-outline-secondary text-start">
                        <i class="bi bi-person me-2"></i>Edit Profil
                    </a>
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary text-start" target="_blank">
                        <i class="bi bi-globe me-2"></i>Lihat Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Announcements -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-megaphone text-primary me-2"></i>Pengumuman Terbaru</h5>
                <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/dashboard/announcements" class="btn btn-sm btn-outline-primary">Kelola</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($announcements)): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-megaphone display-4 text-muted"></i>
                        <p class="text-muted mt-2">Tidak ada pengumuman</p>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($announcements as $announcement): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card bg-light border-0 h-100">
                                    <div class="card-body">
                                        <?php if ($announcement['is_pinned']): ?>
                                            <span class="badge bg-warning text-dark mb-2"><i class="bi bi-pin me-1"></i>Pinned</span>
                                        <?php endif; ?>
                                        <h6><?= htmlspecialchars($announcement['title']) ?></h6>
                                        <p class="text-muted small mb-2"><?= truncate(strip_tags($announcement['content']), 100) ?></p>
                                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?= timeAgo($announcement['created_at']) ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
