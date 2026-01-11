<?php
$currentPage = 'home';
$pageTitle = 'Beranda';

require_once __DIR__ . '/config/config.php';

$memberModel = new Member();
$eventModel = new Event();
$announcementModel = new Announcement();

$totalMembers = $memberModel->count('active');
$totalEvents = $eventModel->count();
$upcomingEvents = $eventModel->getUpcoming(3);
$announcements = $announcementModel->getPublished(3);
$structureMembers = $memberModel->getStructure();

require_once __DIR__ . '/layouts/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content animate-fade-in-up">
                    <span class="badge badge-primary mb-3">
                        <i class="bi bi-stars me-1"></i>Selamat Datang
                    </span>
                    <h1 class="hero-title">
                        Himpunan Mahasiswa Jurusan<br>
                        <span style="color: rgba(255,255,255,0.9)">Teknik Informatika</span>
                    </h1>
                    <p class="hero-subtitle">
                        Bersama membangun generasi unggul yang berkarakter, kreatif, dan inovatif 
                        dalam bidang teknologi informasi untuk kemajuan bangsa.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/pages/about.php" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-info-circle me-2"></i>Tentang Kami
                        </a>
                        <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person-plus me-2"></i>Bergabung
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div class="position-relative">
                    <div class="bg-white bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 350px; height: 350px;">
                        <i class="bi bi-mortarboard-fill text-white" style="font-size: 150px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stats-number"><?= $totalMembers ?>+</div>
                    <div class="stats-label">Anggota Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>
                    <div class="stats-number"><?= $totalEvents ?>+</div>
                    <div class="stats-label">Total Kegiatan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <div class="stats-number">5</div>
                    <div class="stats-label">Divisi</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div class="stats-number">20+</div>
                    <div class="stats-label">Prestasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Preview Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <div class="bg-primary rounded-4 p-5 text-white">
                        <i class="bi bi-quote display-1 opacity-25"></i>
                        <h3 class="mb-3">Visi Kami</h3>
                        <p class="lead mb-0">
                            Menjadi himpunan mahasiswa yang unggul, profesional, dan berdaya saing 
                            dalam mengembangkan potensi akademik dan non-akademik mahasiswa Teknik Informatika.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="section-title">Tentang HMJTKINFO</h2>
                <p class="section-subtitle mb-4">
                    Mengenal lebih dekat organisasi kemahasiswaan yang berdedikasi untuk kemajuan mahasiswa.
                </p>
                <p class="text-muted mb-4">
                    HMJTKINFO adalah organisasi kemahasiswaan yang bergerak untuk mengembangkan 
                    potensi mahasiswa Jurusan Teknik Informatika. Kami berkomitmen untuk memberikan 
                    wadah bagi mahasiswa dalam mengembangkan soft skill dan hard skill.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Pengembangan Akademik</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Pelatihan Skill</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Networking</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Kompetisi IT</span>
                        </div>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/pages/about.php" class="btn btn-primary">
                    <i class="bi bi-arrow-right me-2"></i>Selengkapnya
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events Section -->
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-center">Kegiatan Mendatang</h2>
            <p class="section-subtitle mx-auto">
                Ikuti berbagai kegiatan menarik yang akan kami selenggarakan
            </p>
        </div>
        
        <?php if (empty($upcomingEvents)): ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted"></i>
                <p class="text-muted mt-3">Belum ada kegiatan yang dijadwalkan</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="col-md-4">
                        <div class="event-card">
                            <div class="event-card-image">
                                <?php if ($event['image']): ?>
                                    <img src="<?= ASSETS_URL ?>/uploads/events/<?= $event['image'] ?>" class="w-100 h-100 object-fit-cover" alt="">
                                <?php else: ?>
                                    <i class="bi bi-calendar-event display-1 text-white"></i>
                                <?php endif; ?>
                                <div class="event-card-date">
                                    <div class="event-card-day"><?= date('d', strtotime($event['event_date'])) ?></div>
                                    <div class="event-card-month"><?= date('M', strtotime($event['event_date'])) ?></div>
                                </div>
                            </div>
                            <div class="event-card-body">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2"><?= htmlspecialchars($event['category'] ?? 'Event') ?></span>
                                <h4 class="event-card-title"><?= htmlspecialchars($event['title']) ?></h4>
                                <div class="event-card-meta">
                                    <span><i class="bi bi-clock"></i><?= formatTime($event['start_time']) ?></span>
                                    <span><i class="bi bi-geo-alt"></i><?= htmlspecialchars($event['location'] ?? 'TBA') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="<?= BASE_URL ?>/pages/events.php" class="btn btn-outline-primary">
                    <i class="bi bi-calendar3 me-2"></i>Lihat Semua Kegiatan
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Team Preview Section -->
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-center">Pengurus Inti</h2>
            <p class="section-subtitle mx-auto">
                Kenali para pengurus yang memimpin HMJTKINFO
            </p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <?php 
            $coreMembers = array_filter($structureMembers, function($m) {
                return in_array($m['position'], ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara']);
            });
            foreach (array_slice($coreMembers, 0, 4) as $member): 
            ?>
                <div class="col-lg-3 col-md-6">
                    <div class="team-card">
                        <?php if ($member['photo']): ?>
                            <img src="<?= ASSETS_URL ?>/uploads/members/<?= $member['photo'] ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                        <?php else: ?>
                            <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="bi bi-person display-1 text-primary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="team-card-body">
                            <h5 class="team-card-name"><?= htmlspecialchars($member['name']) ?></h5>
                            <div class="team-card-position"><?= htmlspecialchars($member['position']) ?></div>
                            <div class="team-card-division"><?= htmlspecialchars($member['division']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?= BASE_URL ?>/pages/structure.php" class="btn btn-outline-primary">
                <i class="bi bi-people me-2"></i>Lihat Struktur Lengkap
            </a>
        </div>
    </div>
</section>

<!-- Announcements Section -->
<?php if (!empty($announcements)): ?>
<section class="section bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title text-center">Pengumuman Terbaru</h2>
            <p class="section-subtitle mx-auto">
                Informasi dan pengumuman terkini dari HMJTKINFO
            </p>
        </div>
        
        <div class="row g-4">
            <?php foreach ($announcements as $announcement): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <?php if ($announcement['is_pinned']): ?>
                                <span class="badge bg-warning mb-2"><i class="bi bi-pin me-1"></i>Pinned</span>
                            <?php endif; ?>
                            <h5 class="card-title"><?= htmlspecialchars($announcement['title']) ?></h5>
                            <p class="card-text text-muted">
                                <?= truncate(strip_tags($announcement['content']), 150) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i><?= timeAgo($announcement['created_at']) ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section" style="background: var(--gradient-hero);">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-3" style="font-size: 2.5rem; font-weight: 800;">
                    Siap Bergabung Bersama Kami?
                </h2>
                <p class="text-white opacity-75 mb-4" style="font-size: 1.125rem;">
                    Jadilah bagian dari keluarga besar HMJTKINFO dan kembangkan potensi dirimu bersama kami.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="<?= BASE_URL ?>/auth/register.php" class="btn btn-light btn-lg px-5">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                    <a href="<?= BASE_URL ?>/pages/contact.php" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-envelope me-2"></i>Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
