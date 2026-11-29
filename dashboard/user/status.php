<?php
require_once __DIR__ . '/../../config/config.php';

// Auth Check
if (!isLoggedIn()) {
    redirect('/auth/login.php');
}

$currentPage = 'status_oprec';
$pageTitle = 'Status Penerimaan';
$breadcrumb = [['title' => 'Status Oprec']];

require_once __DIR__ . '/../../layouts/dashboard_header.php';

$user = getCurrentUser();
$userId = $user['id'] ?? null;
$registration = null;

if ($userId) {
    require_once __DIR__ . '/../../models/Recruitment.php';
    $recruitmentModel = new Recruitment();
    $registration = $recruitmentModel->findByUserId($userId);
}
?>

<div class="container-fluid p-0">
    <div class="mb-4">
        <h1 class="h3 mb-1">Status Open Recruitment</h1>
        <p class="text-muted">Pantau perkembangan status seleksi Anda di sini.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <?php if ($registration): ?>
                <!-- Application Status Card -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="bi bi-clipboard-data text-primary me-2"></i>Status Aplikasi</h5>
                            <span class="badge bg-primary rounded-pill px-3 py-2">
                                <?= strtoupper(str_replace('_', ' ', $registration['stage'])) ?>
                            </span>
                        </div>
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
                    <div class="card-footer bg-light p-3 text-center text-muted small">
                        Pendaftaran diajukan pada: <?= date('d F Y', strtotime($registration['created_at'])) ?>
                    </div>
                </div>

            <?php else: ?>
                <!-- Not Registered Yet -->
                <div class="card border-0 shadow-sm rounded-4 text-center p-5">
                    <div class="mb-4">
                        <div class="bg-light rounded-circle p-4 d-inline-block">
                            <i class="bi bi-person-plus display-1 text-secondary opacity-50"></i>
                        </div>
                    </div>
                    <h3>Anda Belum Terdaftar</h3>
                    <p class="text-muted mb-4">Silakan kembali ke halaman utama atau hubungi admin jika terjadi kesalahan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
