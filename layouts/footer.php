    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h3 class="footer-brand"><span>HMJ</span>TKINFO</h3>
                    <p class="mb-4">
                        Himpunan Mahasiswa Jurusan Teknik Informatika adalah organisasi kemahasiswaan yang bergerak dalam pengembangan akademik, minat bakat, dan kesejahteraan mahasiswa.
                    </p>
                    <div class="footer-social">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Menu</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>">Beranda</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/about.php">Tentang Kami</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/structure.php">Struktur Organisasi</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/events.php">Kegiatan</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="<?= BASE_URL ?>/pages/gallery.php">Galeri</a></li>
                        <li><a href="<?= BASE_URL ?>/pages/contact.php">Kontak</a></li>
                        <li><a href="<?= BASE_URL ?>/auth/login.php">Login</a></li>
                        <li><a href="<?= BASE_URL ?>/auth/register.php">Daftar</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <h5 class="footer-title">Kontak Kami</h5>
                    <ul class="footer-links">
                        <li>
                            <i class="bi bi-geo-alt me-2 text-primary"></i>
                            Gedung Teknik Informatika, Kampus Universitas
                        </li>
                        <li>
                            <i class="bi bi-envelope me-2 text-primary"></i>
                            hmjtkinfo@university.ac.id
                        </li>
                        <li>
                            <i class="bi bi-telephone me-2 text-primary"></i>
                            (021) 123-4567
                        </li>
                        <li>
                            <i class="bi bi-clock me-2 text-primary"></i>
                            Senin - Jumat: 08:00 - 16:00
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; <?= date('Y') ?> <strong><?= APP_NAME ?></strong>. All rights reserved. 
                    Made with <i class="bi bi-heart-fill text-danger"></i> by HMJTKINFO Development Team
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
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
