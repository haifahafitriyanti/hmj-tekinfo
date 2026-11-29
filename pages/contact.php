<?php
$currentPage = 'contact';
$pageTitle = 'Kontak';

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Message.php';

$messageModel = new Message();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Mohon lengkapi semua field yang wajib diisi.';
    } elseif (!isValidEmail($email)) {
        $error = 'Format email tidak valid.';
    } else {
        $messageData = [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message
        ];
        
        if ($messageModel->create($messageData)) {
            $success = 'Terima kasih! Pesan Anda telah kami terima. Kami akan segera menghubungi Anda.';
            // Reset form
            $name = $email = $subject = $message = '';
            $_POST = [];
        } else {
            $error = 'Gagal mengirim pesan. Silakan coba lagi nanti.';
        }
    }
}

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Page Header -->
<section class="section bg-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="section-title text-center">Hubungi Kami</h1>
                <p class="section-subtitle mx-auto">
                    Punya pertanyaan atau saran? Jangan ragu untuk menghubungi kami
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h3 class="mb-4">Informasi Kontak</h3>
                
                <div class="card mb-3">
                    <div class="card-body d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-geo-alt text-primary fs-4"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Alamat</h6>
                            <p class="text-muted mb-0">Sekretariat HMJ-TEKINFO PNP</p>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-body d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-envelope text-primary fs-4"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="text-muted mb-0">hmjtkinfo@gmail.com</p>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <div class="card-body d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-telephone text-primary fs-4"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Telepon</h6>
                            <p class="text-muted mb-0">08123456789</p>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body d-flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-clock text-primary fs-4"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Jam Operasional</h6>
                            <p class="text-muted mb-0">Senin - Jumat: 08:00 - 16:00</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6 class="mb-3">Ikuti Kami</h6>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="btn btn-outline-primary"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="mb-4">Kirim Pesan</h3>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div><?= htmlspecialchars($success) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <?= csrfField() ?>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
