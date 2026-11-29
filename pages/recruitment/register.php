<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Recruitment.php';

// Ensure user is logged in
if (!isLoggedIn()) {
    setFlash('error', 'Silakan login terlebih dahulu untuk mendaftar.');
    redirect('/auth/login.php');
}

$user = getCurrentUser();
$recruitmentModel = new Recruitment();

// Check if already registered
if ($recruitmentModel->findByUserId($user['id'])) {
    redirect('/pages/recruitment/index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $nim = sanitize($_POST['nim'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $division1 = sanitize($_POST['division1'] ?? '');
    $reason = sanitize($_POST['reason'] ?? '');
    
    // File Upload Handling
    $cvFile = $_FILES['cv_file'] ?? null;
    $uploadedPath = '';

    if (empty($name) || empty($nim) || empty($division1) || !$cvFile) {
        $error = 'Mohon lengkapi semua field wajib.';
    } else {
        // Handle CV Upload
        if ($cvFile && $cvFile['error'] === 0) {
            $allowed = ['pdf'];
            $ext = strtolower(pathinfo($cvFile['name'], PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed)) {
                $error = 'Format file CV harus PDF.';
            } elseif ($cvFile['size'] > 5 * 1024 * 1024) { // 5MB limit
                $error = 'Ukuran file maksimal 5MB.';
            } else {
                $fileName = uniqid() . '_' . time() . '.' . $ext;
                $uploadDir = ROOT_PATH . '/uploads/recruitment/';
                
                if (move_uploaded_file($cvFile['tmp_name'], $uploadDir . $fileName)) {
                    $uploadedPath = $fileName;
                } else {
                    $error = 'Gagal mengupload file.';
                }
            }
        } else {
            $error = 'Wajib upload CV.';
        }

        if (!$error) {
            $data = [
                'user_id' => $user['id'],
                'name' => $name,
                'nim' => $nim,
                'email' => $email,
                'phone' => $phone,
                'division_choice_1' => $division1,
                'division_choice_2' => null,
                'reason' => $reason,
                'cv_file' => $uploadedPath
            ];

            if ($recruitmentModel->create($data)) {
                setFlash('success', 'Pendaftaran berhasil dikirim! Silakan tunggu hasil seleksi administrasi.');
                redirect('/pages/recruitment/index.php');
            } else {
                $error = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            }
        }
    }
}

$pageTitle = 'Form Pendaftaran Oprec';
require_once __DIR__ . '/../../layouts/header.php';
?>

<div style="height: 80px;"></div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="text-center mb-4">Formulir Pendaftaran</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <?= csrfField() ?>
                            
                            <h5 class="mb-3 text-primary">Data Diri</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NIM</label>
                                    <input type="text" class="form-control" name="nim" required placeholder="Contoh: 2101082001">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. WhatsApp</label>
                                    <input type="text" class="form-control" name="phone" required placeholder="08xxxxxxxx">
                                </div>
                            </div>

                            <h5 class="mb-3 text-primary">Pilihan Divisi</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label class="form-label">Pilih Divisi</label>
                                    <select class="form-select" name="division1" required>
                                        <option value="">Pilih Bidang...</option>
                                        <option value="Bidang Psdm">Bidang Psdm</option>
                                        <option value="Bidang Humas">Bidang Humas</option>
                                        <option value="Bidang Kominfo">Bidang Kominfo</option>
                                        <option value="Bidang Minat Bakat">Bidang Minat Bakat</option>
                                    </select>
                                </div>
                            </div>

                            <h5 class="mb-3 text-primary">Berkas & Motivasi</h5>
                            <div class="mb-3">
                                <label class="form-label">Alasan Bergabung</label>
                                <textarea class="form-control" name="reason" rows="4" required placeholder="Jelaskan motivasi Anda bergabung dengan HMJ..."></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Upload CV (PDF)</label>
                                <input type="file" class="form-control" name="cv_file" accept=".pdf" required>
                                <div class="form-text">Format PDF, maksimal 5MB.</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-3 fw-bold">Kirim Pendaftaran</button>
                                <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
