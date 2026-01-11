<?php
$currentPage = 'users';
$pageTitle = 'Edit Pengguna';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$userModel = new User();
$id = $_GET['id'] ?? 0;
$user = $userModel->find($id);

if (!$user) {
    setFlash('danger', 'Pengguna tidak ditemukan');
    redirect('/dashboard/users');
}

$breadcrumb = [
    ['title' => 'Pengguna', 'url' => BASE_URL . '/dashboard/users'],
    ['title' => 'Edit']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $phone = sanitize($_POST['phone'] ?? '');
    
    if (empty($name) || empty($email)) {
        $error = 'Nama dan email harus diisi';
    } elseif (!isValidEmail($email)) {
        $error = 'Format email tidak valid';
    } elseif ($userModel->emailExists($email, $id)) {
        $error = 'Email sudah digunakan';
    } elseif ($password && strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } else {
        $data = [
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'phone' => $phone
        ];
        
        if ($password) {
            $data['password'] = $password;
        }
        
        if ($userModel->update($id, $data)) {
            Auth::logActivity('update_user', 'Updated user: ' . $name);
            setFlash('success', 'Pengguna berhasil diperbarui');
            redirect('/dashboard/users');
        } else {
            $error = 'Gagal memperbarui pengguna';
        }
    }
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Edit Pengguna</h1>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <?= csrfField() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role">
                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="<?= BASE_URL ?>/dashboard/users" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
