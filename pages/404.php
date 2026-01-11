<?php
$currentPage = '404';
$pageTitle = '404 - Halaman Tidak Ditemukan';

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="display-1 text-primary mb-4" style="font-size: 8rem; font-weight: 800;">404</div>
                <h2 class="mb-3">Halaman Tidak Ditemukan</h2>
                <p class="text-muted mb-4">
                    Maaf, halaman yang Anda cari tidak dapat ditemukan. 
                    Mungkin halaman telah dipindahkan atau dihapus.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <a href="<?= BASE_URL ?>" class="btn btn-primary">
                        <i class="bi bi-house me-1"></i>Kembali ke Beranda
                    </a>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
