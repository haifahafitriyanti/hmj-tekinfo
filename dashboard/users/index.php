<?php
$currentPage = 'users';
$pageTitle = 'Pengguna';
$breadcrumb = [['title' => 'Pengguna']];

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$userModel = new User();
$users = $userModel->getAll();

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Data Pengguna</h1>
        <p class="page-subtitle">Kelola pengguna sistem</p>
    </div>
    <a href="<?= BASE_URL ?>/dashboard/users/create.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pengguna
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Login Terakhir</th>
                    <th>Terdaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if ($user['avatar']): ?>
                                    <img src="<?= ASSETS_URL ?>/uploads/avatars/<?= $user['avatar'] ?>" class="avatar" alt="">
                                <?php else: ?>
                                    <div class="avatar avatar-placeholder"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                                <?php endif; ?>
                                <strong><?= htmlspecialchars($user['name']) ?></strong>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $user['last_login'] ? timeAgo($user['last_login']) : '-' ?></td>
                        <td><?= formatDate($user['created_at']) ?></td>
                        <td class="text-end">
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>/dashboard/users/edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>/dashboard/users/delete.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete()">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
