<?php
$currentPage = 'profile';
$pageTitle = 'Profil Saya';
$breadcrumb = [['title' => 'Profil']];

require_once __DIR__ . '/../config/config.php';
Auth::requireLogin();

$userModel = new User();
$userId = $_SESSION['user_id'];
$user = $userModel->find($userId);

$memberModel = new Member();
$member = $memberModel->findByUserId($userId);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        
        if (empty($name) || empty($email)) {
            $error = 'Nama dan email harus diisi';
        } elseif (!isValidEmail($email)) {
            $error = 'Format email tidak valid';
        } elseif ($userModel->emailExists($email, $userId)) {
            $error = 'Email sudah digunakan';
        } else {
            $data = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone
            ];
            
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
                $upload = uploadFile($_FILES['avatar'], 'uploads/avatars');
                if ($upload['success']) {
                    if ($user['avatar']) deleteFile($user['avatar'], 'uploads/avatars');
                    $data['avatar'] = $upload['filename'];
                    $_SESSION['user_avatar'] = $upload['filename'];
                }
            }
            
            if ($userModel->update($userId, $data)) {
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $success = 'Profil berhasil diperbarui';
                $user = $userModel->find($userId);
            } else {
                $error = 'Gagal memperbarui profil';
            }
        }
    } elseif ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($currentPassword) || empty($newPassword)) {
            $error = 'Password lama dan baru harus diisi';
        } elseif (strlen($newPassword) < 6) {
            $error = 'Password baru minimal 6 karakter';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Konfirmasi password tidak cocok';
        } elseif (!password_verify($currentPassword, $user['password'])) {
            $error = 'Password lama tidak benar';
        } else {
            if ($userModel->update($userId, ['password' => $newPassword])) {
                $success = 'Password berhasil diubah';
            } else {
                $error = 'Gagal mengubah password';
            }
        }
    }
    elseif ($action === 'update_member_profile') {
        $member_nim = sanitize($_POST['member_nim'] ?? '');
        $member_phone = sanitize($_POST['member_phone'] ?? '');
        $member_address = sanitize($_POST['member_address'] ?? '');
        $member_division = sanitize($_POST['member_division'] ?? '');
        $member_position = sanitize($_POST['member_position'] ?? '');
        $member_angkatan = sanitize($_POST['member_angkatan'] ?? '');
        $member_status = sanitize($_POST['member_status'] ?? 'active');

        if (!$member) {
            $error = 'Profil anggota tidak ditemukan. Hubungi administrator.';
        } else {
            if (!empty($member_nim) && $memberModel->nimExists($member_nim, $member['id'])) {
                $error = 'NIM sudah terdaftar';
            } else {
                $data = [
                    'nim' => $member_nim,
                    'phone' => $member_phone,
                    'address' => $member_address,
                    'division' => $member_division,
                    'position' => $member_position,
                    'angkatan' => $member_angkatan,
                    'status' => $member_status
                ];

                if (isset($_FILES['member_photo']) && $_FILES['member_photo']['error'] === 0) {
                    $upload = uploadFile($_FILES['member_photo'], 'uploads/members');
                    if ($upload['success']) {
                        if (!empty($member['photo'])) deleteFile($member['photo'], 'uploads/members');
                        $data['photo'] = $upload['filename'];
                    } else {
                        $error = $upload['message'];
                    }
                }

                if (!$error) {
                    if ($memberModel->update($member['id'], $data)) {
                        $success = 'Profil anggota berhasil diperbarui';
                        $member = $memberModel->findByUserId($userId);
                    } else {
                        $error = 'Gagal memperbarui profil anggota';
                    }
                }
            }
        }
    }
}

require_once __DIR__ . '/../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Profil Saya</h1>
    <p class="page-subtitle">Kelola informasi akun Anda</p>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <?php if ($user['avatar']): ?>
                    <img src="<?= BASE_URL ?>/uploads/avatars/<?= $user['avatar'] ?>" class="avatar avatar-xl mb-3" alt="">
                <?php else: ?>
                    <div class="avatar avatar-xl avatar-placeholder mx-auto mb-3" style="font-size: 2rem;">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <h4><?= htmlspecialchars($user['name']) ?></h4>
                <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                <span class="badge bg-<?= $user['role'] === 'admin' ? 'primary' : 'secondary' ?>"><?= ucfirst($user['role']) ?></span>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Informasi Profil</h6>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Profil</label>
                            <input type="file" class="form-control" name="avatar" accept="image/*">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                </form>
            </div>
        </div>
        
        <?php if ($member): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0">Profil Anggota</h6>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="update_member_profile">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIM</label>
                            <input type="text" class="form-control" name="member_nim" value="<?= htmlspecialchars($member['nim'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" name="member_phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Angkatan</label>
                            <input type="text" class="form-control" name="member_angkatan" value="<?= htmlspecialchars($member['angkatan'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bidang</label>
                            <select class="form-select" name="member_division">
                                <option value="">Pilih Bidang</option>
                                <?php 
                                $divisions = ['Pengurus Inti', 'Bidang Psdm', 'Bidang Humas', 'Bidang Kominfo', 'Bidang Minat Bakat'];
                                foreach ($divisions as $div): 
                                ?>
                                    <option value="<?= $div ?>" <?= ($member['division'] === $div) ? 'selected' : '' ?>><?= $div ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select class="form-select" name="member_position">
                                <option value="">Pilih Jabatan</option>
                                <?php 
                                $positions = ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Koordinator', 'Anggota'];
                                foreach ($positions as $pos): 
                                ?>
                                    <option value="<?= $pos ?>" <?= ($member['position'] === $pos) ? 'selected' : '' ?>><?= $pos ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="member_address" rows="2"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Anggota</label>
                            <?php if (!empty($member['photo'])): ?>
                                <div class="mb-2">
                                    <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" class="avatar avatar-lg" alt="">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="member_photo" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="member_status">
                                <option value="active" <?= ($member['status'] === 'active') ? 'selected' : '' ?>>Aktif</option>
                                <option value="inactive" <?= ($member['status'] === 'inactive') ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-save me-1"></i>Simpan Profil Anggota</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Ubah Password</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Password Lama <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-warning mt-3"><i class="bi bi-key me-1"></i>Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/dashboard_footer.php'; ?>
