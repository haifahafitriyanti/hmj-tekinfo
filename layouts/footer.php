    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h3 class="footer-brand"><span class="text-orange">HMJ</span>TKINFO</h3>
                    <p class="footer-desc mb-3">
                        Himpunan Mahasiswa Jurusan Teknologi Informasi Politeknik Negeri Padang. Wadah perjuangan aspirasi, kreativitas, dan akselerasi potensi mahasiswa TI.
                    </p>
                    <p class="text-white-50 small mb-3">
                        <i class="bi bi-calendar-check me-1 text-orange"></i>Periode Kepengurusan: <strong>2026/2027</strong>
                    </p>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-10 rounded-pill mb-4 border border-white border-opacity-10">
                        <span class="pulse-dot" style="width: 8px; height: 8px; background: #22C55E; border-radius: 50%; display: inline-block;"></span>
                        <span class="text-white small fw-semibold">1 Online</span>
                    </div>
                    <div class="footer-social">
                        <a href="https://instagram.com/hmjtekinfopnp" target="_blank" title="Instagram @hmjtekinfopnp"><i class="bi bi-instagram"></i></a>
                        <a href="https://tiktok.com" target="_blank" title="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="https://youtube.com" target="_blank" title="YouTube"><i class="bi bi-youtube"></i></a>
                        <a href="https://github.com" target="_blank" title="GitHub"><i class="bi bi-github"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Navigasi</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>"><i class="bi bi-chevron-right me-1 text-orange small"></i>Beranda</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Visi & Misi</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php#sejarahSection"><i class="bi bi-chevron-right me-1 text-orange small"></i>Sejarah</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/structure.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Struktur Pengurus</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/events.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Agenda Kegiatan</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/wish.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Wish Wall</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/pages/gallery.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Galeri Foto</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/contact.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Hubungi Kami</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/recruitment/index.php"><i class="bi bi-chevron-right me-1 text-orange small"></i>Pendaftaran Oprec</a></li>
                        <li><a href="https://sia.hmjtekinfo.com" target="_blank"><i class="bi bi-box-arrow-up-right me-1 text-orange small"></i>SIA (Sistem Anggota)</a></li>
                        <li><a href="<?= BASE_URL ?>/auth/login.php"><i class="bi bi-box-arrow-in-right me-1 text-orange small"></i>Portal Login</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <h5 class="footer-title">Sekretariat</h5>
                    <ul class="footer-links">
                        <li class="d-flex align-items-start gap-2 mb-2">
                            <i class="bi bi-geo-alt-fill text-orange mt-1"></i>
                            <a href="https://maps.app.goo.gl/LTwhq6GAchajRBYq8" target="_blank" class="text-white-50 text-decoration-none">
                                Gedung E Lantai 1, Kampus PNP, Limau Manis, Padang, Sumatera Barat
                                <i class="bi bi-box-arrow-up-right ms-1 small text-orange"></i>
                            </a>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-envelope-fill text-orange"></i>
                            <a href="mailto:halo@hmjtekinfo.com" class="text-white-50 text-decoration-none">halo@hmjtekinfo.com</a>
                        </li>
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-instagram text-orange"></i>
                            <a href="https://instagram.com/hmjtekinfopnp" target="_blank" class="text-white-50 text-decoration-none">@hmjtekinfopnp</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; <?= date('Y') ?> <strong class="text-white"><?= APP_NAME ?></strong>. Politeknik Negeri Padang. All rights reserved.
                </p>
                <div class="fw-bold text-orange tracking-widest text-uppercase small" style="letter-spacing: 0.15em;">
                    <i class="bi bi-stars me-1"></i>Loyalitas Tanpa Batas
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Back to top button -->
    <button type="button" class="btn btn-primary rounded-circle shadow-lg position-fixed" id="backToTopBtn" 
            style="bottom: 25px; right: 25px; width: 48px; height: 48px; display: none; z-index: 1050; align-items: center; justify-content: center;"
            onclick="window.scrollTo({top: 0, behavior: 'smooth'})" title="Kembali ke atas">
        <i class="bi bi-arrow-up fs-5"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Navbar scroll effect & Back to top
        const backToTopBtn = document.getElementById('backToTopBtn');
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                if (navbar) navbar.classList.add('scrolled');
                if (backToTopBtn) backToTopBtn.style.display = 'flex';
            } else {
                if (navbar) navbar.classList.remove('scrolled');
                if (backToTopBtn) backToTopBtn.style.display = 'none';
            }
        });
        
        // Auto hide toast
        document.querySelectorAll('.toast').forEach(toast => {
            setTimeout(() => {
                toast.classList.remove('show');
            }, 5000);
        });
    </script>
    
    <?php if (isset($extraJs)): ?>
        <?= $extraJs ?>
    <?php endif; ?>
</body>
</html>
