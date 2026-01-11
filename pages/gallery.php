<?php
$currentPage = 'gallery';
$pageTitle = 'Galeri';

require_once __DIR__ . '/../config/config.php';

$galleryModel = new Gallery();
$galleries = $galleryModel->getAll(24);

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Page Header -->
<section class="section bg-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="section-title text-center">Galeri HMJTKINFO</h1>
                <p class="section-subtitle mx-auto">
                    Dokumentasi kegiatan dan momen berharga HMJTKINFO
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="section">
    <div class="container">
        <?php if (empty($galleries)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-images"></i>
                </div>
                <h4 class="empty-state-title">Belum Ada Foto</h4>
                <p class="empty-state-text">Galeri foto belum tersedia.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($galleries as $gallery): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="card overflow-hidden">
                            <a href="<?= ASSETS_URL ?>/uploads/gallery/<?= $gallery['image'] ?>" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="<?= ASSETS_URL ?>/uploads/gallery/<?= $gallery['image'] ?>" data-caption="<?= htmlspecialchars($gallery['caption'] ?? '') ?>">
                                <img src="<?= ASSETS_URL ?>/uploads/gallery/<?= $gallery['image'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= htmlspecialchars($gallery['caption'] ?? 'Gallery Image') ?>">
                            </a>
                            <?php if ($gallery['caption']): ?>
                                <div class="card-body py-2">
                                    <p class="card-text small text-muted mb-0"><?= htmlspecialchars($gallery['caption']) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center">
                <img src="" id="modalImage" class="img-fluid rounded" alt="">
                <p class="text-white mt-2" id="modalCaption"></p>
            </div>
        </div>
    </div>
</div>

<?php 
$extraJs = '
<script>
    document.querySelectorAll("[data-bs-toggle=\'modal\']").forEach(function(el) {
        el.addEventListener("click", function(e) {
            e.preventDefault();
            document.getElementById("modalImage").src = this.dataset.src;
            document.getElementById("modalCaption").textContent = this.dataset.caption;
        });
    });
</script>
';
require_once __DIR__ . '/../layouts/footer.php'; 
?>
