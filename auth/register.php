<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Recruitment.php';

Auth::requireGuest();

$error = '';
$success = '';

// Data for form retention
$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'nim' => '',
    'division1' => '',
    'division2' => '',
    'reason' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and collect input
    $formData['name'] = sanitize($_POST['name'] ?? '');
    $formData['email'] = sanitize($_POST['email'] ?? '');
    $formData['phone'] = sanitize($_POST['phone'] ?? '');
    $formData['nim'] = sanitize($_POST['nim'] ?? '');
    $formData['division1'] = sanitize($_POST['division1'] ?? '');
    $formData['division2'] = sanitize($_POST['division2'] ?? '');
    $formData['reason'] = sanitize($_POST['reason'] ?? '');
    
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $cvFile = $_FILES['cv_file'] ?? null;

    // Validation
    if (empty($formData['name']) || empty($formData['email']) || empty($password) || empty($formData['nim']) || empty($formData['division1'])) {
        $error = 'Mohon lengkapi semua field wajib.';
    } elseif (!isValidEmail($formData['email'])) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (!$cvFile || $cvFile['error'] !== 0) {
        $error = 'Wajib upload CV (PDF).';
    } else {
        $userModel = new User();
        
        if ($userModel->emailExists($formData['email'])) {
            $error = 'Email sudah terdaftar. Silakan login jika sudah punya akun.';
        } else {
            // Handle File Upload first (to avoid creating user if upload fails)
            $allowed = ['pdf'];
            $ext = strtolower(pathinfo($cvFile['name'], PATHINFO_EXTENSION));
            $uploadedPath = '';
            
            if (!in_array($ext, $allowed)) {
                $error = 'Format file CV harus PDF.';
            } elseif ($cvFile['size'] > 5 * 1024 * 1024) {
                $error = 'Ukuran file maksimal 5MB.';
            } else {
                $fileName = uniqid() . '_' . time() . '.' . $ext;
                $uploadDir = ROOT_PATH . '/uploads/recruitment/';
                
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                if (move_uploaded_file($cvFile['tmp_name'], $uploadDir . $fileName)) {
                    $uploadedPath = $fileName;
                    
                    // Proceed with Transaction (Manual logic)
                    // 1. Create User
                    $userId = $userModel->create([
                        'name' => $formData['name'],
                        'email' => $formData['email'],
                        'password' => $password,
                        'phone' => $formData['phone'],
                        'role' => 'user'
                    ]);

                    if ($userId) {
                        // 2. Create Recruitment Data
                        $recruitmentModel = new Recruitment();
                        $recruitmentData = [
                            'user_id' => $userId,
                            'name' => $formData['name'],
                            'nim' => $formData['nim'],
                            'email' => $formData['email'], // redundant but keeping schema consistency
                            'phone' => $formData['phone'],
                            'division_choice_1' => $formData['division1'],
                            'division_choice_2' => $formData['division2'],
                            'reason' => $formData['reason'],
                            'cv_file' => $uploadedPath
                        ];

                        if ($recruitmentModel->create($recruitmentData)) {
                            // Auto Login
                            $_SESSION['user_id'] = $userId;
                            $_SESSION['user_name'] = $formData['name'];
                            $_SESSION['user_email'] = $formData['email'];
                            $_SESSION['user_role'] = 'user';
                            
                            Auth::logActivity('register_oprec', 'Registered and applied for Oprec');
                            
                            setFlash('success', 'Pendaftaran berhasil! Selamat berjuang di tahap selanjutnya.');
                            redirect('/pages/recruitment/index.php');
                        } else {
                            $error = 'Gagal menyimpan data rekrutmen. Silakan hubungi admin.';
                            // Note: User is created but recruitment failed. ideally revert but simple flow for now.
                        }
                    } else {
                        $error = 'Gagal membuat akun user.';
                    }
                } else {
                    $error = 'Gagal mengupload file CV.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Oprec - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= ASSETS_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg animate-fade-in-up">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-5">
                            <h1 class="h3 fw-bold text-primary mb-2"><span>HMJ</span>TKINFO</h1>
                            <h2 class="h4">Formulir Pendaftaran Oprec</h2>
                            <p class="text-muted">Buat akun dan daftar seleksi kepengurusan sekaligus.</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" enctype="multipart/form-data">
                            <?= csrfField() ?>
                            
                            <h5 class="mb-3 text-primary border-bottom pb-2">Informasi Akun & Kontak</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($formData['name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($formData['email']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control border-end-0" id="password" name="password" placeholder="Min. 6 karakter" required>
                                        <span class="input-group-text bg-white border-start-0 cursor-pointer" onclick="togglePass('password')"><i class="bi bi-eye"></i></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control border-end-0" id="confirm_password" name="confirm_password" required>
                                        <span class="input-group-text bg-white border-start-0 cursor-pointer" onclick="togglePass('confirm_password')"><i class="bi bi-eye"></i></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. WhatsApp</label>
                                    <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($formData['phone']) ?>" required placeholder="08xxxxxxxx">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">NIM</label>
                                    <input type="text" class="form-control" name="nim" value="<?= htmlspecialchars($formData['nim']) ?>" required placeholder="Contoh: 2101082001">
                                </div>
                            </div>

                            <h5 class="mb-3 text-primary border-bottom pb-2">Peminatan Divisi</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pilihan 1 (Prioritas)</label>
                                    <select class="form-select" name="division1" required>
                                        <option value="">Pilih Bidang...</option>
                                        <option value="Bidang Psdm" <?= $formData['division1'] == 'Bidang Psdm' ? 'selected' : '' ?>>Bidang Psdm</option>
                                        <option value="Bidang Humas" <?= $formData['division1'] == 'Bidang Humas' ? 'selected' : '' ?>>Bidang Humas</option>
                                        <option value="Bidang Kominfo" <?= $formData['division1'] == 'Bidang Kominfo' ? 'selected' : '' ?>>Bidang Kominfo</option>
                                        <option value="Bidang Minat Bakat" <?= $formData['division1'] == 'Bidang Minat Bakat' ? 'selected' : '' ?>>Bidang Minat Bakat</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Pilihan 2 (Opsional)</label>
                                    <select class="form-select" name="division2">
                                        <option value="">Pilih Bidang...</option>
                                        <option value="Bidang Psdm" <?= $formData['division2'] == 'Bidang Psdm' ? 'selected' : '' ?>>Bidang Psdm</option>
                                        <option value="Bidang Humas" <?= $formData['division2'] == 'Bidang Humas' ? 'selected' : '' ?>>Bidang Humas</option>
                                        <option value="Bidang Kominfo" <?= $formData['division2'] == 'Bidang Kominfo' ? 'selected' : '' ?>>Bidang Kominfo</option>
                                        <option value="Bidang Minat Bakat" <?= $formData['division2'] == 'Bidang Minat Bakat' ? 'selected' : '' ?>>Bidang Minat Bakat</option>
                                    </select>
                                </div>
                            </div>
                            
                            <h5 class="mb-3 text-primary border-bottom pb-2">Berkas Pendukung</h5>
                            <div class="mb-3">
                                <label class="form-label">Alasan Bergabung</label>
                                <textarea class="form-control" name="reason" rows="3" required placeholder="Ceritakan motivasi singkat Anda..."><?= htmlspecialchars($formData['reason']) ?></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Upload CV (PDF)</label>
                                <input type="file" class="form-control" name="cv_file" accept=".pdf" required>
                                <div class="form-text">Maksimal 5MB. Pastikan data di CV benar.</div>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                                <label class="form-check-label text-muted" for="terms">
                                    Saya menyatakan data yang diisi adalah benar dan siap mengikuti rangkaian seleksi.
                                </label>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-3 fw-bold">Kirim Pendaftaran</button>
                            </div>
                            
                            <p class="text-center text-muted mt-4 mb-0">
                                Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login.php" class="text-primary fw-semibold">Masuk disini</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass(id) {
            const el = document.getElementById(id);
            if (el.type === 'password') el.type = 'text';
            else el.type = 'password';
        }
    </script>
</body>
</html>
