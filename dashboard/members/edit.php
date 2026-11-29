<?php
$currentPage = 'members';
$pageTitle = 'Edit Anggota';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$memberModel = new Member();
$id = $_GET['id'] ?? 0;
$member = $memberModel->find($id);

if (!$member) {
    setFlash('danger', 'Anggota tidak ditemukan');
    redirect('/dashboard/members');
}

$breadcrumb = [
    ['title' => 'Anggota', 'url' => BASE_URL . '/dashboard/members'],
    ['title' => 'Edit']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $nim = sanitize($_POST['nim'] ?? '');
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $division = sanitize($_POST['division'] ?? '');
    $position = sanitize($_POST['position'] ?? '');
    $angkatan = sanitize($_POST['angkatan'] ?? '');
    $status = sanitize($_POST['status'] ?? 'active');
    
    if (empty($nim) || empty($name)) {
        $error = 'NIM dan Nama harus diisi';
    } elseif ($memberModel->nimExists($nim, $id)) {
        $error = 'NIM sudah terdaftar';
    } else {
        $data = [
            'nim' => $nim,
            'name' => $name,
            'phone' => $phone,
            'address' => $address,
            'division' => $division,
            'position' => $position,
            'angkatan' => $angkatan,
            'status' => $status
        ];
        
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $upload = uploadFile($_FILES['photo'], 'uploads/members');
            if ($upload['success']) {
                if ($member['photo']) {
                    deleteFile($member['photo'], 'uploads/members');
                }
                $data['photo'] = $upload['filename'];
            } else {
                $error = $upload['message'];
            }
        }
        
        if (!$error) {
            if ($memberModel->update($id, $data)) {
                Auth::logActivity('update_member', 'Updated member: ' . $name);
                setFlash('success', 'Data anggota berhasil diperbarui');
                redirect('/dashboard/members');
            } else {
                $error = 'Gagal memperbarui data';
            }
        }
    }
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Edit Anggota</h1>
    <p class="page-subtitle">Perbarui data anggota <?= htmlspecialchars($member['name']) ?></p>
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
                        <div class="col-md-6">
                            <label class="form-label">NIM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nim" value="<?= htmlspecialchars($member['nim']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($member['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Angkatan</label>
                            <input type="text" class="form-control" name="angkatan" value="<?= htmlspecialchars($member['angkatan'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bidang</label>
                            <select class="form-select" name="division">
                                <option value="">Pilih Bidang</option>
                                <?php 
                                $divisions = ['Pengurus Inti', 'Bidang Psdm', 'Bidang Humas', 'Bidang Kominfo', 'Bidang Komdis', 'Bidang Minat Bakat', 'Bidang Danus'];
                                foreach ($divisions as $div): 
                                ?>
                                    <option value="<?= $div ?>" <?= $member['division'] === $div ? 'selected' : '' ?>><?= $div ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select class="form-select" name="position">
                                <option value="">Pilih Jabatan</option>
                                <?php 
                                $positions = ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Koordinator', 'Anggota'];
                                foreach ($positions as $pos): 
                                ?>
                                    <option value="<?= $pos ?>" <?= $member['position'] === $pos ? 'selected' : '' ?>><?= $pos ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="address" rows="2"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto</label>
                            <?php if ($member['photo']): ?>
                                <div class="mb-2">
                                    <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" class="avatar avatar-lg" alt="">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="active" <?= $member['status'] === 'active' ? 'selected' : '' ?>>Aktif</option>
                                <option value="inactive" <?= $member['status'] === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                        <a href="<?= BASE_URL ?>/dashboard/members" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
