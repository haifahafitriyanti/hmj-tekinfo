<?php
$currentPage = 'home';
$pageTitle = 'HMJ Tekinfo - Loyalitas Tanpa Batas';

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/Wish.php';

$memberModel = new Member();
$eventModel = new Event();
$announcementModel = new Announcement();
$galleryModel = new Gallery();
$wishModel = new Wish();

$totalMembers = $memberModel->count('active');
$totalEvents = $eventModel->count();
$totalGalleries = $galleryModel->count();

// Get upcoming events, fallback to latest events if none upcoming
$displayEvents = $eventModel->getUpcoming(3);
$isUpcoming = true;
if (empty($displayEvents)) {
    $displayEvents = $eventModel->getAll(3);
    $isUpcoming = false;
}

$announcements = $announcementModel->getPublished(3);
$structureMembers = $memberModel->getStructure();
$recentGalleries = $galleryModel->getAll(8);
$featuredWishes = $wishModel->getAll(3);

// Pengecekan apakah user sudah bergabung
$isAlreadyMember = false;
if (isLoggedIn()) {
    if (isAdmin()) {
        $isAlreadyMember = true;
    } else {
        $currentUser = getCurrentUser();
        if ($memberModel->findByUserId($currentUser['id'])) {
            $isAlreadyMember = true;
        }
    }
}

// Pengurus Inti data
$pengurusInti = [];
foreach ($structureMembers as $m) {
    if (($m['division'] ?? '') === 'Pengurus Inti') {
        $pengurusInti[] = $m;
    }
}

$ketuaUmum = null;
$wakilKetua = null;
$sekretarisList = [];
$bendaharaList = [];

foreach ($pengurusInti as $pi) {
    if ($pi['position'] === 'Ketua') {
        $ketuaUmum = $pi;
    } elseif ($pi['position'] === 'Wakil Ketua') {
        $wakilKetua = $pi;
    } elseif ($pi['position'] === 'Sekretaris') {
        $sekretarisList[] = $pi;
    } elseif ($pi['position'] === 'Bendahara') {
        $bendaharaList[] = $pi;
    }
}

require_once __DIR__ . '/layouts/header.php';
?>

<!-- 1. Hero Section dengan Slogan Resmi "Loyalitas Tanpa Batas" -->
<section class="hero-section" id="heroSection">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge-pill">
                        <span class="pulse-dot"></span>
                        <span>Periode Kepengurusan &bull; 2026/2027</span>
                    </div>
                    <h1 class="hero-title">
                        Himpunan Mahasiswa Jurusan <br>
                        <span class="highlight">Teknologi Informasi</span>
                    </h1>
                    
                    <!-- Official Slogan Bar (Identitas Resmi hmjtekinfo.com) -->
                    <div class="d-flex align-items-center gap-3 my-3">
                        <div style="height: 2px; width: 35px; background: rgba(249, 115, 22, 0.7); border-radius: 2px;"></div>
                        <span class="text-uppercase fw-bold tracking-widest text-warning small" style="letter-spacing: 0.25em;">
                            Loyalitas Tanpa Batas
                        </span>
                        <div style="height: 2px; width: 35px; background: rgba(249, 115, 22, 0.7); border-radius: 2px;"></div>
                    </div>
                    
                    <p class="hero-subtitle">
                        Organisasi mahasiswa tingkat jurusan Politeknik Negeri Padang sebagai wadah perjuangan aspirasi, kreativitas, dan akselerasi potensi mahasiswa di bidang Teknologi Informasi.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/pages/about.php" class="btn btn-primary btn-lg px-4 shadow">
                            <i class="bi bi-bullseye me-2"></i>Visi & Misi
                        </a>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-diagram-3 me-2"></i>Struktur Pengurus
                        </a>
                        <a href="<?= BASE_URL ?>/pages/wish.php" class="btn btn-outline-warning btn-lg px-4">
                            <i class="bi bi-chat-heart me-2"></i>Wish Wall
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div class="hero-visual-wrapper mx-auto">
                    <!-- Floating Badge Top Left -->
                    <div class="floating-glass-badge badge-top-left">
                        <span class="pulse-dot"></span>
                        <div class="text-start">
                            <div class="fw-bold"><?= $totalMembers ?>+ Mahasiswa</div>
                            <div class="small text-muted text-white-50">Keluarga Besar TI</div>
                        </div>
                    </div>
                    
                    <!-- Main Showcase Card -->
                    <div class="hero-visual-card">
                        <img src="<?= ASSETS_URL ?>/img/hero_tech.jpg?v=<?= file_exists(ROOT_PATH . '/assets/img/hero_tech.jpg') ? filemtime(ROOT_PATH . '/assets/img/hero_tech.jpg') : time() ?>" alt="Showcase HMJ-TEKINFO">
                    </div>
                    
                    <!-- Floating Badge Bottom Right -->
                    <div class="floating-glass-badge badge-bottom-right">
                        <i class="bi bi-shield-fill-check text-warning fs-5"></i>
                        <div class="text-start">
                            <div class="fw-bold">6 Bidang Strategis</div>
                            <div class="small text-muted text-white-50">Loyalitas Tanpa Batas</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Activity Carousel Banner (Seperti di hmjtekinfo.com) -->
<?php if (!empty($recentGalleries)): ?>
<section class="py-4 bg-dark border-bottom border-secondary border-opacity-25" id="carouselBannerSection">
    <div class="container">
        <div id="homeBannerCarousel" class="carousel slide carousel-fade rounded-4 overflow-hidden shadow-lg" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php foreach ($recentGalleries as $i => $item): ?>
                    <button type="button" data-bs-target="#homeBannerCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner">
                <?php foreach ($recentGalleries as $i => $item): ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>" data-bs-interval="4500">
                        <div style="height: 380px; position: relative; background: #000;">
                            <img src="<?= UPLOAD_URL ?>/gallery/<?= htmlspecialchars($item['image']) ?>" class="d-block w-100 h-100 object-fit-cover opacity-75" alt="<?= htmlspecialchars($item['caption'] ?? 'Dokumentasi HMJ Tekinfo') ?>">
                            <div class="carousel-caption d-none d-md-block text-start p-4 rounded-4" style="background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(8px); max-width: 500px; bottom: 30px; left: 30px;">
                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small mb-2">Dokumentasi Kegiatan</span>
                                <h5 class="fw-bold text-white mb-1"><?= htmlspecialchars($item['caption'] ?? 'Aktivitas HMJ Tekinfo') ?></h5>
                                <p class="small text-white-50 mb-0"><i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($item['created_at'])) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. Stats Section -->
<section class="section py-5 bg-white border-bottom" id="statsSection">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stats-number"><?= $totalMembers ?>+</div>
                    <div class="stats-label">Anggota Aktif</div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-calendar2-check-fill"></i>
                    </div>
                    <div class="stats-number"><?= $totalEvents ?>+</div>
                    <div class="stats-label">Program & Kegiatan</div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <div class="stats-number">6</div>
                    <div class="stats-label">Bidang Resmi</div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div class="stats-number"><?= $totalGalleries ?>+</div>
                    <div class="stats-label">Dokumentasi & Prestasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Sambutan & Visi Misi Section -->
<section class="section py-5" style="background-color: var(--gray-50);" id="visionSection">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left: Sambutan Ketua Umum -->
            <div class="col-lg-5">
                <div class="sambutan-card">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="sambutan-avatar-wrapper mb-0">
                            <?php if ($ketuaUmum && $ketuaUmum['photo']): ?>
                                <img src="<?= BASE_URL ?>/uploads/members/<?= $ketuaUmum['photo'] ?>" alt="<?= htmlspecialchars($ketuaUmum['name']) ?>" class="sambutan-avatar">
                            <?php else: ?>
                                <div class="sambutan-avatar d-flex align-items-center justify-content-center bg-secondary">
                                    <i class="bi bi-person-fill fs-1 text-white"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark fw-bold mb-1 px-3 py-1 rounded-pill">
                                <i class="bi bi-patch-check-fill me-1"></i>Ketua Umum
                            </span>
                            <h4 class="text-white mb-0 fw-bold"><?= htmlspecialchars($ketuaUmum['name'] ?? 'Rivelino Wahyu Rizky') ?></h4>
                            <span class="text-white-50 small">Angkatan <?= htmlspecialchars($ketuaUmum['angkatan'] ?? '2023') ?></span>
                        </div>
                    </div>
                    
                    <p class="sambutan-quote">
                        "Melangkah bersama menciptakan sinergi nyata, berinovasi tanpa henti, dan menjadikan HMJ-TEKINFO sebagai rumah yang inspiratif serta kolaboratif bagi seluruh mahasiswa teknologi informasi."
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary">
                        <span class="small text-white-50">HMJ-TEKINFO PNP</span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-warning small text-decoration-none fw-semibold">
                            Lihat Struktur Lengkap <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Right: Visi & Misi Kami -->
            <div class="col-lg-7">
                <span class="text-orange fw-bold text-uppercase small tracking-wide">
                    <i class="bi bi-compass me-1"></i>Arah Gerak Organisasi
                </span>
                <h2 class="section-title mt-1">Visi & Misi HMJTKINFO</h2>
                <p class="section-subtitle mb-4">
                    Komitmen teguh untuk mewujudkan lingkungan akademik dan organisasi yang unggul, inklusif, dan adaptif terhadap kemajuan teknologi.
                </p>
                
                <div class="card border-0 shadow-sm p-4 rounded-4 mb-4" style="background: linear-gradient(135deg, #FFF7ED 0%, #FFFFFF 100%); border-left: 4px solid var(--primary) !important;">
                    <h5 class="fw-bold text-orange mb-2"><i class="bi bi-eye-fill me-2"></i>Visi</h5>
                    <p class="mb-0 text-dark">
                        Menjadi himpunan mahasiswa yang <strong>unggul, profesional, dan berdaya saing</strong> dalam mengembangkan potensi keilmuan, kepemimpinan, dan kreativitas mahasiswa di bidang teknologi informasi.
                    </p>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-orange fs-5 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Pengembangan Kompetensi</h6>
                                <p class="small text-muted mb-0">Pelatihan coding, networking, workshop IT, dan riset teknologi mutakhir.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-orange fs-5 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Kaderisasi & Karakter</h6>
                                <p class="small text-muted mb-0">Membentuk mahasiswa berintegritas tinggi, solutif, dan berjiwa pemimpin.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-orange fs-5 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Jejaring & Kolaborasi</h6>
                                <p class="small text-muted mb-0">Membangun sinergi aktif dengan alumni, industri digital, dan instansi luar.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-orange fs-5 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Pengabdian Masyarakat</h6>
                                <p class="small text-muted mb-0">Implementasi karya dan literasi digital yang berdampak nyata bagi masyarakat.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="<?= BASE_URL ?>/pages/about.php" class="btn btn-outline-primary px-4">
                    Pelajari Sejarah & Nilai Organisasi <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 5. Enam (6) Bidang Resmi HMJ Tekinfo (Persis seperti di hmjtekinfo.com) -->
<section class="section py-5 bg-white" id="divisionsSection">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-orange fw-bold text-uppercase small tracking-wide">
                <i class="bi bi-grid-fill me-1"></i>Struktur Kerja
            </span>
            <h2 class="section-title text-center mt-1">Bidang Kepengurusan</h2>
            <p class="section-subtitle mx-auto">
                HMJ Tekinfo memiliki 6 bidang strategis yang aktif menggerakkan roda organisasi dan melayani mahasiswa TI PNP.
            </p>
        </div>
        
        <div class="row g-4">
            <!-- 1. PSDM -->
            <div class="col-lg-4 col-md-6">
                <div class="division-card">
                    <div class="division-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>
                    <h3 class="division-title">PSDM</h3>
                    <p class="division-desc">
                        <strong>Pengembangan Sumber Daya Manusia</strong>: Bertanggung jawab atas kaderisasi mahasiswa, upgrading skill, pelatihan kepemimpinan, dan pengembangan karakter anggota TI.
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill small">
                            <i class="bi bi-people me-1 text-orange"></i>Kaderisasi & Skill
                        </span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-orange fw-semibold small">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- 2. DANUS -->
            <div class="col-lg-4 col-md-6">
                <div class="division-card">
                    <div class="division-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <h3 class="division-title">DANUS</h3>
                    <p class="division-desc">
                        <strong>Dana dan Usaha</strong>: Mengelola kemandirian finansial organisasi melalui unit wirausaha, penyediaan merchandise resmi, dan penggalangan dana kreatif himpunan.
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill small">
                            <i class="bi bi-shop me-1 text-orange"></i>Kewirausahaan
                        </span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-orange fw-semibold small">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- 3. HUMAS -->
            <div class="col-lg-4 col-md-6">
                <div class="division-card">
                    <div class="division-icon">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    <h3 class="division-title">HUMAS</h3>
                    <p class="division-desc">
                        <strong>Hubungan Masyarakat</strong>: Jembatan komunikasi eksternal organisasi, menjalin relasi lintas ormawa, jejaring alumni TI, mitra industri, dan aksi sosial kemasyarakatan.
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill small">
                            <i class="bi bi-globe me-1 text-orange"></i>Relasi & Kemitraan
                        </span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-orange fw-semibold small">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- 4. KOMDIS -->
            <div class="col-lg-4 col-md-6">
                <div class="division-card">
                    <div class="division-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3 class="division-title">KOMDIS</h3>
                    <p class="division-desc">
                        <strong>Komisi Disiplin</strong>: Mengawal ketertiban tata tertib, memelihara etika profesionalisme mahasiswa, serta menjaga nilai integritas dan rasa tanggung jawab dalam keluarga besar HMJ.
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill small">
                            <i class="bi bi-lock me-1 text-orange"></i>Integritas & Tertib
                        </span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-orange fw-semibold small">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- 5. KOMINFO -->
            <div class="col-lg-4 col-md-6">
                <div class="division-card">
                    <div class="division-icon">
                        <i class="bi bi-broadcast"></i>
                    </div>
                    <h3 class="division-title">KOMINFO</h3>
                    <p class="division-desc">
                        <strong>Komunikasi & Informasi</strong>: Mengelola citra dan branding digital, media sosial resmi (@hmjtekinfopnp), konten kreatif, desain visual, portal informasi, serta website resmi.
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill small">
                            <i class="bi bi-camera-video me-1 text-orange"></i>Media & Website
                        </span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-orange fw-semibold small">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- 6. MIKAT -->
            <div class="col-lg-4 col-md-6">
                <div class="division-card">
                    <div class="division-icon">
                        <i class="bi bi-lightbulb-fill"></i>
                    </div>
                    <h3 class="division-title">MIKAT</h3>
                    <p class="division-desc">
                        <strong>Minat dan Bakat</strong>: Mengakomodasi dan menyalurkan potensi non-akademik mahasiswa di bidang olahraga, esport, kesenian, serta kejuaraan kompetisi teknologi mahasiswa.
                    </p>
                    <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="badge bg-light text-dark px-3 py-2 rounded-pill small">
                            <i class="bi bi-trophy me-1 text-orange"></i>Olahraga & Seni
                        </span>
                        <a href="<?= BASE_URL ?>/pages/structure.php" class="text-orange fw-semibold small">
                            Detail <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Wish Wall Showcase (Fitur Khas Komunitas hmjtekinfo.com) -->
<section class="section py-5" style="background-color: #F8FAFC;" id="wishWallHomeSection">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="text-orange fw-bold text-uppercase small tracking-wide">
                    <i class="bi bi-chat-heart-fill me-1"></i>Komunitas
                </span>
                <h2 class="section-title mt-1 mb-0">Wish Wall</h2>
                <p class="section-subtitle mb-0">Pesan dan harapan dari semua orang untuk HMJ-Tekinfo.</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="<?= BASE_URL ?>/pages/wish.php" class="btn btn-outline-primary rounded-pill px-4">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featuredWishes as $index => $w): 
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

<!-- 7. Kegiatan Section -->
<section class="section py-5 bg-white" id="eventsSection">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">
            <div>
                <span class="text-orange fw-bold text-uppercase small tracking-wide">
                    <i class="bi bi-calendar-check me-1"></i>Aktivitas Kampus
                </span>
                <h2 class="section-title mt-1 mb-0"><?= $isUpcoming ? 'Kegiatan Mendatang' : 'Kegiatan & Agenda Terbaru' ?></h2>
            </div>
            <a href="<?= BASE_URL ?>/pages/events.php" class="btn btn-outline-primary mt-3 mt-md-0">
                Lihat Semua Kegiatan <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($displayEvents as $event): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="event-card h-100 shadow-sm border-0">
                        <div class="event-card-image position-relative">
                            <?php if (!empty($event['image'])): ?>
                                <img src="<?= UPLOAD_URL ?>/events/<?= htmlspecialchars($event['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($event['title']) ?>">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);">
                                    <i class="bi bi-calendar-event fs-1 text-orange mb-2"></i>
                                    <span class="small fw-semibold text-white-50">HMJ-TEKINFO Event</span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="event-card-date">
                                <div class="event-card-day"><?= date('d', strtotime($event['event_date'])) ?></div>
                                <div class="event-card-month"><?= date('M Y', strtotime($event['event_date'])) ?></div>
                            </div>
                        </div>
                        
                        <div class="event-card-body d-flex flex-column">
                            <div class="d-flex gap-2 align-items-center mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill">
                                    <?= htmlspecialchars($event['category'] ?? 'Event') ?>
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill small">
                                    <i class="bi bi-check-circle me-1"></i><?= ucfirst($event['status'] ?? 'Active') ?>
                                </span>
                            </div>
                            
                            <h4 class="event-card-title"><?= htmlspecialchars($event['title']) ?></h4>
                            <p class="text-muted small mb-3 flex-grow-1">
                                <?= !empty($event['description']) ? truncate(strip_tags($event['description']), 90) : 'Agenda kegiatan resmi Himpunan Mahasiswa Jurusan Teknologi Informasi PNP.' ?>
                            </p>
                            
                            <div class="event-card-meta border-top pt-3 mt-auto">
                                <span><i class="bi bi-clock me-1"></i><?= !empty($event['start_time']) ? formatTime($event['start_time']) : 'Sesuai Jadwal' ?></span>
                                <span><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'Kampus PNP') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. Pengurus Inti Section -->
<section class="section py-5" style="background-color: var(--gray-50);" id="coreLeadershipSection">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-orange fw-bold text-uppercase small tracking-wide">
                <i class="bi bi-stars me-1"></i>Nakhoda Kepengurusan
            </span>
            <h2 class="section-title text-center mt-1">Pengurus Inti</h2>
            <p class="section-subtitle mx-auto">
                Pimpinan dan koordinator utama yang bertanggung jawab menggerakkan roda organisasi HMJTKINFO.
            </p>
        </div>
        
        <!-- Row 1: Ketua & Wakil Ketua (Besar & Center) -->
        <div class="row g-4 justify-content-center mb-4">
            <?php if ($ketuaUmum): ?>
            <div class="col-lg-4 col-md-6">
                <div class="team-card h-100 shadow border-0 position-relative">
                    <div class="position-absolute top-0 end-0 m-3 z-2">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-award-fill me-1"></i>Ketua Umum
                        </span>
                    </div>
                    <?php if (!empty($ketuaUmum['photo'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/members/<?= htmlspecialchars($ketuaUmum['photo']) ?>" alt="<?= htmlspecialchars($ketuaUmum['name']) ?>" style="height: 360px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 360px;">
                            <i class="bi bi-person display-1 text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="team-card-body">
                        <h4 class="team-card-name"><?= htmlspecialchars($ketuaUmum['name']) ?></h4>
                        <div class="team-card-position text-orange fw-bold mb-1">Ketua Umum</div>
                        <div class="text-muted small">
                            <i class="bi bi-mortarboard me-1"></i>Angkatan <?= htmlspecialchars($ketuaUmum['angkatan'] ?? '2023') ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($wakilKetua): ?>
            <div class="col-lg-4 col-md-6">
                <div class="team-card h-100 shadow border-0 position-relative">
                    <div class="position-absolute top-0 end-0 m-3 z-2">
                        <span class="badge bg-secondary text-white fw-bold px-3 py-2 rounded-pill shadow-sm">
                            <i class="bi bi-star-fill me-1"></i>Wakil Ketua
                        </span>
                    </div>
                    <?php if (!empty($wakilKetua['photo'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/members/<?= htmlspecialchars($wakilKetua['photo']) ?>" alt="<?= htmlspecialchars($wakilKetua['name']) ?>" style="height: 360px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 360px;">
                            <i class="bi bi-person display-1 text-primary"></i>
                        </div>
                    <?php endif; ?>
                    <div class="team-card-body">
                        <h4 class="team-card-name"><?= htmlspecialchars($wakilKetua['name']) ?></h4>
                        <div class="team-card-position text-orange fw-bold mb-1">Wakil Ketua Umum</div>
                        <div class="text-muted small">
                            <i class="bi bi-mortarboard me-1"></i>Angkatan <?= htmlspecialchars($wakilKetua['angkatan'] ?? '2024') ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Row 2: Sekretaris & Bendahara -->
        <div class="row g-4 justify-content-center">
            <?php 
            $subOfficers = array_merge($sekretarisList, $bendaharaList);
            foreach ($subOfficers as $officer): 
            ?>
                <div class="col-lg-3 col-md-6">
                    <div class="team-card h-100 shadow-sm border-0">
                        <?php if (!empty($officer['photo'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/members/<?= htmlspecialchars($officer['photo']) ?>" alt="<?= htmlspecialchars($officer['name']) ?>" style="height: 280px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 280px;">
                                <i class="bi bi-person display-1 text-primary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="team-card-body">
                            <h5 class="team-card-name mb-1"><?= htmlspecialchars($officer['name']) ?></h5>
                            <div class="team-card-position text-orange fw-bold mb-1 small"><?= htmlspecialchars($officer['position']) ?></div>
                            <div class="text-muted small">
                                <i class="bi bi-mortarboard me-1"></i>Angkatan <?= htmlspecialchars($officer['angkatan'] ?? '-') ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>/pages/structure.php" class="btn btn-primary px-4 py-2 shadow-sm">
                <i class="bi bi-diagram-3 me-2"></i>Lihat Struktur Pengurus Lengkap (48+ Anggota)
            </a>
        </div>
    </div>
</section>

<!-- 9. FAQ Section (Pertanyaan Umum - Persis seperti di hmjtekinfo.com) -->
<section class="section py-5 bg-white" id="faqSection">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-orange fw-bold text-uppercase small tracking-wide">
                <i class="bi bi-question-circle-fill me-1"></i>FAQ
            </span>
            <h2 class="section-title text-center mt-1">Pertanyaan Umum</h2>
            <p class="section-subtitle mx-auto">
                Informasi penting seputar organisasi, kegiatan, dan keterlibatan mahasiswa di HMJ Tekinfo.
            </p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush shadow-sm rounded-4 border p-2" id="accordionFaq">
                    <!-- Q1 -->
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Apa itu HMJ Tekinfo?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-muted">
                                HMJ Tekinfo adalah Himpunan Mahasiswa Jurusan Teknologi Informasi Politeknik Negeri Padang (PNP). Organisasi kemahasiswaan yang menaungi seluruh mahasiswa TI PNP dengan slogan kebanggaan <strong>"Loyalitas Tanpa Batas"</strong>.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q2 -->
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Apa saja bidang yang ada di HMJ Tekinfo?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-muted">
                                HMJ Tekinfo memiliki <strong>6 bidang strategis</strong>: 
                                <ul>
                                    <li><strong>PSDM</strong> (Pengembangan Sumber Daya Manusia)</li>
                                    <li><strong>DANUS</strong> (Dana dan Usaha)</li>
                                    <li><strong>HUMAS</strong> (Hubungan Masyarakat)</li>
                                    <li><strong>KOMDIS</strong> (Komisi Disiplin)</li>
                                    <li><strong>KOMINFO</strong> (Komunikasi dan Informasi)</li>
                                    <li><strong>MIKAT</strong> (Minat dan Bakat)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q3 -->
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Bagaimana cara mengirim pesan di Wish Wall HMJ Tekinfo?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-muted">
                                Kamu bisa mengirimkan harapan, doa, atau pesan positif secara instan melalui halaman <strong><a href="<?= BASE_URL ?>/pages/wish.php" class="text-orange">Wish Wall</a></strong> di website resmi HMJ Tekinfo, memilih warna sticky note kesukaanmu, dan menyematkannya untuk dibaca semua orang!
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q4 -->
                    <div class="accordion-item border-bottom">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Di mana lokasi sekretariat HMJ Tekinfo?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-muted">
                                HMJ Tekinfo berlokasi di <strong>Gedung E Lantai 1, Kampus Politeknik Negeri Padang, Limau Manis, Padang, Sumatera Barat</strong>. Kamu juga bisa mengecek rutenya langsung via <a href="https://maps.app.goo.gl/LTwhq6GAchajRBYq8" target="_blank" class="text-orange fw-semibold">Google Maps di sini</a>.
                            </div>
                        </div>
                    </div>
                    
                    <!-- Q5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed fw-bold py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Bagaimana cara menghubungi HMJ Tekinfo?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionFaq">
                            <div class="accordion-body text-muted">
                                Kamu dapat menghubungi kami melalui formulir kontak di website ini, melalui email resmi di <strong>halo@hmjtekinfo.com</strong>, atau melalui direct message akun Instagram kami di <strong><a href="https://instagram.com/hmjtekinfopnp" target="_blank" class="text-orange">@hmjtekinfopnp</a></strong>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 10. Call to Action (CTA) Section -->
<section class="section position-relative py-5 overflow-hidden" 
         style="background: radial-gradient(circle at 80% 20%, rgba(249, 115, 22, 0.3) 0%, transparent 60%), linear-gradient(135deg, #0F172A 0%, #1E293B 100%);">
    <div class="container position-relative z-2 py-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="bi bi-shield-lock-fill me-1"></i>Loyalitas Tanpa Batas
                </span>
                <h2 class="text-white mb-3" style="font-size: clamp(2rem, 3.5vw, 2.75rem); font-weight: 800; letter-spacing: -0.02em;">
                    Siap Berkontribusi & Berkembang Bersama Kami?
                </h2>
                <p class="text-white-50 mb-4 fs-5" style="max-width: 620px; margin: 0 auto;">
                    Dapatkan pengalaman organisasi nyata, perluas koneksi industri IT, dan asah potensimu di keluarga besar HMJ-TEKINFO PNP.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <?php if (!$isAlreadyMember): ?>
                    <a href="<?= BASE_URL ?>/pages/recruitment/index.php" class="btn btn-primary btn-lg px-5 shadow-lg">
                        <i class="bi bi-person-plus-fill me-2"></i>Daftar Open Recruitment
                    </a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/pages/contact.php" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-envelope-fill me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
