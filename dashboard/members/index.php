<?php
$currentPage = 'members';
$pageTitle = 'Data Anggota';
$breadcrumb = [['title' => 'Anggota']];

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$memberModel = new Member();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$result = $memberModel->paginate($page, 10, $search, $status);
$members = $result['data'];
$totalPages = $result['total_pages'];

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Data Anggota</h1>
        <p class="page-subtitle">Kelola data anggota HMJTKINFO</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/members/create.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Anggota
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Cari nama, NIM, atau divisi..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
            </div>
            <?php if ($search || $status): ?>
                <div class="col-md-2">
                    <a href="<?= BASE_URL ?>/dashboard/members" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>NIM</th>
                    <th>Divisi</th>
                    <th>Jabatan</th>
                    <th>Angkatan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                            <span class="text-muted">Tidak ada data ditemukan</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($member['photo']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" class="avatar" alt="">
                                    <?php else: ?>
                                        <div class="avatar avatar-placeholder"><?= strtoupper(substr($member['name'], 0, 1)) ?></div>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= htmlspecialchars($member['name']) ?></strong>
                                        <?php if ($member['phone']): ?>
                                            <br><small class="text-muted"><?= htmlspecialchars($member['phone']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($member['nim']) ?></td>
                            <td><?= htmlspecialchars($member['division'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($member['position'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($member['angkatan'] ?? '-') ?></td>
                            <td><?= statusBadge($member['status']) ?></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/dashboard/members/view.php?id=<?= $member['id'] ?>" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/dashboard/members/edit.php?id=<?= $member['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/dashboard/members/delete.php?id=<?= $member['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirmDelete()">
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

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
    <div class="mt-4">
        <?= generatePagination($page, $totalPages, BASE_URL . '/dashboard/members') ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
