<?php
$currentPage = 'members';
$pageTitle = 'Tambah Anggota';

require_once __DIR__ . '/../../config/config.php';
Auth::requireAdmin();

$breadcrumb = [
    ['title' => 'Anggota', 'url' => BASE_URL . '/dashboard/members'],
    ['title' => 'Tambah']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::verifyCSRF();
    
    $memberModel = new Member();
    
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
    } elseif ($memberModel->nimExists($nim)) {
        $error = 'NIM sudah terdaftar';
    } else {
        $photo = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $upload = uploadFile($_FILES['photo'], 'uploads/members');
            if ($upload['success']) {
                $photo = $upload['filename'];
            } else {
                $error = $upload['message'];
            }
        }
        
        if (!$error) {
            $memberId = $memberModel->create([
                'nim' => $nim,
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'division' => $division,
                'position' => $position,
                'angkatan' => $angkatan,
                'photo' => $photo,
                'status' => $status
            ]);
            
            if ($memberId) {
                Auth::logActivity('create_member', 'Created member: ' . $name);
                setFlash('success', 'Anggota berhasil ditambahkan');
                redirect('/dashboard/members');
            } else {
                $error = 'Gagal menambahkan anggota';
            }
        }
    }
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';
?>

<div class="page-header">
    <h1 class="page-title">Tambah Anggota Baru</h1>
    <p class="page-subtitle">Lengkapi form berikut untuk menambahkan anggota baru</p>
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
                            <input type="text" class="form-control" name="nim" value="<?= htmlspecialchars($_POST['nim'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Angkatan</label>
                            <input type="text" class="form-control" name="angkatan" value="<?= htmlspecialchars($_POST['angkatan'] ?? '') ?>" placeholder="2023">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bidang</label>
                            <select class="form-select" name="division">
                                <option value="">Pilih Bidang</option>
                                <option value="Pengurus Inti">Pengurus Inti</option>
                                <option value="Bidang Psdm">Bidang Psdm</option>
                                <option value="Bidang Humas">Bidang Humas</option>
                                <option value="Bidang Kominfo">Bidang Kominfo</option>
                                <option value="Bidang Komdis">Bidang Komdis</option>
                                <option value="Bidang Minat Bakat">Bidang Minat Bakat</option>
                                <option value="Bidang Danus">Bidang Danus</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select class="form-select" name="position">
                                <option value="">Pilih Jabatan</option>
                                <option value="Ketua">Ketua</option>
                                <option value="Wakil Ketua">Wakil Ketua</option>
                                <option value="Sekretaris">Sekretaris</option>
                                <option value="Bendahara">Bendahara</option>
                                <option value="Koordinator">Koordinator</option>
                                <option value="Anggota">Anggota</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="address" rows="2"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto</label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG. Maks: 5MB</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="active">Aktif</option>
                                <option value="inactive">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="<?= BASE_URL ?>/dashboard/members" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
