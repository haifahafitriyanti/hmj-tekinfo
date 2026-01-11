<?php
$currentPage = 'members';
$pageTitle = 'Detail Anggota';

require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$memberModel = new Member();
$attendanceModel = new Attendance();

$id = $_GET['id'] ?? 0;
$member = $memberModel->find($id);

if (!$member) {
    setFlash('danger', 'Anggota tidak ditemukan');
    redirect('/dashboard/members');
}

$breadcrumb = [
    ['title' => 'Anggota', 'url' => BASE_URL . '/dashboard/members'],
    ['title' => 'Detail']
];

$attendanceStats = $attendanceModel->getMemberStats($id);
$attendanceHistory = $attendanceModel->getByMember($id);

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Detail Anggota</h1>
        <p class="page-subtitle">Informasi lengkap tentang anggota</p>
    </div>
    <?php if (isAdmin()): ?>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/dashboard/members/edit.php?id=<?= $id ?>" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="<?= BASE_URL ?>/dashboard/members/delete.php?id=<?= $id ?>" class="btn btn-danger" onclick="return confirmDelete()">
                <i class="bi bi-trash me-1"></i>Hapus
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <?php if ($member['photo']): ?>
                    <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" class="avatar avatar-xl mb-3" alt="">
                <?php else: ?>
                    <div class="avatar avatar-xl avatar-placeholder mx-auto mb-3" style="font-size: 2rem;">
                        <?= strtoupper(substr($member['name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <h4><?= htmlspecialchars($member['name']) ?></h4>
                <p class="text-primary mb-1"><?= htmlspecialchars($member['position'] ?? 'Anggota') ?></p>
                <p class="text-muted"><?= htmlspecialchars($member['division'] ?? '-') ?></p>
                <?= statusBadge($member['status']) ?>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Statistik Kehadiran</h6>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-4">
                        <h4 class="text-success mb-0"><?= $attendanceStats['hadir'] ?? 0 ?></h4>
                        <small class="text-muted">Hadir</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-warning mb-0"><?= $attendanceStats['izin'] ?? 0 ?></h4>
                        <small class="text-muted">Izin</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger mb-0"><?= $attendanceStats['tidak_hadir'] ?? 0 ?></h4>
                        <small class="text-muted">Tidak Hadir</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Informasi Pribadi</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">NIM</th>
                        <td><?= htmlspecialchars($member['nim']) ?></td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td><?= htmlspecialchars($member['name']) ?></td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td><?= htmlspecialchars($member['phone'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Angkatan</th>
                        <td><?= htmlspecialchars($member['angkatan'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td><?= htmlspecialchars($member['address'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Terdaftar</th>
                        <td><?= formatDate($member['created_at'], 'd F Y H:i') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">Riwayat Kehadiran</h6>
            </div>
            <div class="card-body">
                <?php if (empty($attendanceHistory)): ?>
                    <p class="text-muted text-center py-3">Belum ada riwayat kehadiran</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kegiatan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($attendanceHistory, 0, 10) as $attendance): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($attendance['event_title']) ?></td>
                                        <td><?= formatDate($attendance['event_date']) ?></td>
                                        <td><?= statusBadge($attendance['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
