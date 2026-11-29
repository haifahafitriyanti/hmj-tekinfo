<?php
require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Status Open Recruitment';
require_once __DIR__ . '/../../layouts/header.php';

$user = getCurrentUser();
$userId = $user['id'] ?? null;
$registration = null;

if ($userId) {
    require_once __DIR__ . '/../../models/Recruitment.php';
    $recruitmentModel = new Recruitment();
    $registration = $recruitmentModel->findByUserId($userId);
}

// Stage Helper
function getStageClass($currentStage, $checkStage) {
    $stages = ['administrasi', 'event', 'wawancara', 'lulus', 'tidak_lulus'];
    // Simple logic: if current index >= check index, it's active/completed
    // This is just for visual "timeline" if we want one
    return '';
}
?>

<div style="height: 80px;"></div>

<section class="section py-5 bg-light" style="min-height: 90vh;">
    <div class="container">
        <!-- Header Section -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <?php if ($user): ?>
                <div class="d-flex justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 20px;">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Halo, <?= htmlspecialchars($user['name']) ?>!</h5>
                            <small class="text-muted">Calon Pengurus HMJTKINFO</small>
                        </div>
                    </div>
                    <?php if (!$registration): ?>
                        <span class="badge bg-secondary">Belum Mendaftar</span>
                    <?php else: ?>
                        <span class="badge bg-primary">Terdaftar</span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php if ($registration): ?>
                    <!-- Application Status Card -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom p-4">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard-data text-primary me-2"></i>Status Aplikasi</h5>
                        </div>
                        <div class="card-body p-5 text-center">
                            
                            <!-- Visual Stage Indicator -->
                            <?php 
                                $stage = $registration['stage'];
                                $icon = 'file-earmark-text';
                                $title = 'Verifikasi Berkas';
                                $desc = 'Berkas Anda sedang diperiksa oleh panitia.';
                                $color = 'primary';
                                
                                if ($stage == 'event') {
                                    $icon = 'calendar-check';
                                    $title = 'Tahap Event / Percobaan';
                                    $desc = 'Selamat! Anda lolos ke tahap pembuktian skill dan keaktifan.';
                                    $color = 'warning';
                                } elseif ($stage == 'wawancara') {
                                    $icon = 'mic';
                                    $title = 'Tahap Wawancara';
                                    $desc = 'Selangkah lagi! Siapkan diri Anda untuk sesi wawancara.';
                                    $color = 'info';
                                } elseif ($stage == 'lulus') {
                                    $icon = 'trophy';
                                    $title = 'Selamat Bergabung!';
                                    $desc = 'Selamat! Anda dinyatakan LULUS menjadi pengurus HMJTKINFO.';
                                    $color = 'success';
                                } elseif ($stage == 'tidak_lulus') {
                                    $icon = 'emoji-frown';
                                    $title = 'Mohon Maaf';
                                    $desc = 'Terima kasih atas partisipasinya. Tetap semangat dan coba lagi tahun depan!';
                                    $color = 'danger';
                                }
                            ?>

                            <div class="d-inline-block p-4 rounded-circle bg-<?= $color ?> bg-opacity-10 mb-4 animate-bounce">
                                <i class="bi bi-<?= $icon ?> text-<?= $color ?> display-4"></i>
                            </div>
                            
                            <h2 class="fw-bold mb-2"><?= $title ?></h2>
                            <p class="text-muted fs-5 mb-4"><?= $desc ?></p>

                             <div class="d-flex justify-content-center gap-2 mb-4">
                                 <span class="badge bg-light text-dark border px-3 py-2">
                                     <i class="bi bi-hash me-1"></i>Divisi: <?= htmlspecialchars($registration['division_choice_1']) ?>
                                 </span>
                             </div>

                            <!-- Notes Section -->
                            <div class="bg-light rounded-3 p-4 text-start border-start border-4 border-<?= $color ?>">
                                <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Catatan Panitia:</h6>
                                <p class="mb-0 text-secondary">
                                    <?= $registration['notes'] ? nl2br(htmlspecialchars($registration['notes'])) : 'Belum ada catatan tambahan untuk saat ini.' ?>
                                </p>
                            </div>

                        </div>
                    </div>

                <?php else: ?>
                    <!-- Not Registered Yet -->
                    <div class="card border-0 shadow-lg rounded-4 text-center p-5 animate-fade-in">
                        <div class="mb-4">
                            <img src="<?= ASSETS_URL ?>/img/logo.png" alt="<?= APP_NAME ?>" class="img-fluid" style="max-height: 120px; filter: drop-shadow(0 5px 15px rgba(0,0,0,0.1));">
                        </div>
                        <h3 class="fw-bold mb-3">Anda Belum Terdaftar</h3>
                        <p class="text-muted mb-4 mx-auto" style="max-width: 500px;">Silakan isi formulir pendaftaran untuk mengikuti seleksi Open Recruitment dan menjadi bagian dari keluarga besar HMJTKINFO.</p>
                        <div class="d-grid d-sm-block gap-3">
                            <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
                                <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
