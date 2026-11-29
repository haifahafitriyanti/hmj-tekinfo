<?php
$currentPage = 'wish';
$pageTitle = 'Wish Wall - Pesan & Harapan';

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Wish.php';

$wishModel = new Wish();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    $color = sanitize($_POST['color'] ?? 'yellow');
    
    if (empty($name) || empty($message)) {
        $error = 'Nama dan pesan harapan tidak boleh kosong.';
    } elseif (strlen($message) > 400) {
        $error = 'Pesan maksimal 400 karakter.';
    } else {
        $allowedColors = ['yellow', 'sky', 'pink', 'green'];
        if (!in_array($color, $allowedColors)) {
            $color = 'yellow';
        }
        
        if ($wishModel->create(['name' => $name, 'message' => $message, 'color' => $color])) {
            $success = 'Harapanmu telah tersemat di Wish Wall HMJ-TEKINFO!';
        } else {
            $error = 'Gagal mengirim pesan. Silakan coba lagi.';
        }
    }
}

$wishes = $wishModel->getAll(24);

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Header Section -->
<section class="section bg-white border-bottom py-5">
    <div class="container text-center">
        <span class="text-orange fw-bold text-uppercase small tracking-wide">
            <i class="bi bi-chat-heart-fill me-1"></i>Ruang Aspirasi & Doa
        </span>
        <h1 class="section-title text-center mt-1">Wish Wall HMJ-TEKINFO</h1>
        <p class="section-subtitle mx-auto">
            Sematkan pesan, doa, dan harapan positifmu untuk kemajuan bersama mahasiswa Jurusan Teknologi Informasi Politeknik Negeri Padang.
        </p>
        
        <div class="mt-4">
            <button type="button" class="btn btn-primary px-4 py-2 shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#createWishModal">
                <i class="bi bi-pencil-square me-2"></i>Tulis Harapanmu Sekarang
            </button>
        </div>
    </div>
</section>

<!-- Wish Wall Grid -->
<section class="section py-5" style="background-color: #F8FAFC;">
    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success d-flex align-items-center mb-4 rounded-4 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($success) ?></div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4 rounded-4 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($wishes as $index => $w): 
                $colorClass = 'wish-yellow';
                if ($w['color'] === 'sky') $colorClass = 'wish-sky';
                elseif ($w['color'] === 'pink') $colorClass = 'wish-pink';
                elseif ($w['color'] === 'green') $colorClass = 'wish-green';
                
                $tiltClass = ($index % 2 == 0) ? 'wish-tilt-left' : 'wish-tilt-right';
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="wish-card <?= $colorClass ?> <?= $tiltClass ?>">
                        <div class="wish-pin"></div>
                        <i class="bi bi-quote wish-quote-icon"></i>
                        <p class="wish-message">
                            "<?= htmlspecialchars($w['message']) ?>"
                        </p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-dark border-opacity-10 mt-auto">
                            <span class="wish-author fw-bold text-truncate me-2"><?= htmlspecialchars($w['name']) ?></span>
                            <small class="text-muted small"><?= date('d M Y', strtotime($w['created_at'])) ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Modal Create Wish -->
<div class="modal fade" id="createWishModal" tabindex="-1" aria-labelledby="createWishModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold" id="createWishModalLabel">
                    <i class="bi bi-stars text-warning me-2"></i>Kirim Pesan ke Wish Wall
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <?= csrfField() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="wishName" class="form-label fw-semibold">Nama / Panggilan</label>
                        <input type="text" class="form-control" id="wishName" name="name" placeholder="Contoh: Satria / Mahasiswa TI '24" required maxlength="80">
                    </div>
                    
                    <div class="mb-3">
                        <label for="wishMessage" class="form-label fw-semibold">Pesan & Harapan</label>
                        <textarea class="form-control" id="wishMessage" name="message" rows="4" placeholder="Tuliskan harapan, motivasi, atau kesanmu..." required maxlength="400"></textarea>
                        <div class="form-text small">Maksimal 400 karakter.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Warna Sticky Note</label>
                        <div class="d-flex gap-3">
                            <label class="d-flex align-items-center gap-1 cursor-pointer">
                                <input type="radio" name="color" value="yellow" checked>
                                <span class="badge" style="background:#FFF59D; color:#5D4037; border:1px solid #FBC02D;">Kuning</span>
                            </label>
                            <label class="d-flex align-items-center gap-1 cursor-pointer">
                                <input type="radio" name="color" value="sky">
                                <span class="badge" style="background:#E1F5FE; color:#01579B; border:1px solid #81D4FA;">Biru Langit</span>
                            </label>
                            <label class="d-flex align-items-center gap-1 cursor-pointer">
                                <input type="radio" name="color" value="pink">
                                <span class="badge" style="background:#FCE4EC; color:#880E4F; border:1px solid #F48FB1;">Pink Pastel</span>
                            </label>
                            <label class="d-flex align-items-center gap-1 cursor-pointer">
                                <input type="radio" name="color" value="green">
                                <span class="badge" style="background:#E8F5E9; color:#1B5E20; border:1px solid #A5D6A7;">Hijau Mint</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                        <i class="bi bi-send me-1"></i>Sematkan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
