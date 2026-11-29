<?php
$currentPage = 'events';
$pageTitle = 'Kegiatan';

require_once __DIR__ . '/../config/config.php';

$eventModel = new Event();
$upcomingEvents = $eventModel->getUpcoming(10);
$pastEvents = $eventModel->getPast(10);

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Page Header -->
<section class="section bg-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="section-title text-center">Kegiatan HMJTKINFO</h1>
                <p class="section-subtitle mx-auto">
                    Ikuti berbagai kegiatan menarik yang diselenggarakan HMJTKINFO
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="section">
    <div class="container">
        <h2 class="h3 mb-4">
            <i class="bi bi-calendar-check text-primary me-2"></i>Kegiatan Mendatang
        </h2>
        
        <?php if (empty($upcomingEvents)): ?>
            <div class="card">
                <div class="card-body py-5 text-center">
                    <i class="bi bi-calendar-x display-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">Belum ada kegiatan yang dijadwalkan</p>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="event-card h-100">
                            <div class="event-card-image">
                                <?php if ($event['image']): ?>
                                    <img src="<?= UPLOAD_URL ?>/events/<?= $event['image'] ?>" class="w-100 h-100 object-fit-cover" alt="">
                                <?php else: ?>
                                    <i class="bi bi-calendar-event display-1 text-white"></i>
                                <?php endif; ?>
                                <div class="event-card-date">
                                    <div class="event-card-day"><?= date('d', strtotime($event['event_date'])) ?></div>
                                    <div class="event-card-month"><?= date('M', strtotime($event['event_date'])) ?></div>
                                </div>
                            </div>
                            <div class="event-card-body">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2">
                                    <?= htmlspecialchars($event['category'] ?? 'Event') ?>
                                </span>
                                <h4 class="event-card-title"><?= htmlspecialchars($event['title']) ?></h4>
                                <p class="text-muted small mb-3"><?= truncate($event['description'], 100) ?></p>
                                <div class="event-card-meta">
                                    <span><i class="bi bi-clock"></i><?= formatTime($event['start_time']) ?> - <?= formatTime($event['end_time']) ?></span>
                                    <span><i class="bi bi-geo-alt"></i><?= htmlspecialchars($event['location'] ?? 'TBA') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Past Events -->
<section class="section bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="text-orange fw-bold text-uppercase small tracking-wide">
                    <i class="bi bi-clock-history me-1"></i>Arsip Aktivitas
                </span>
                <h2 class="section-title mt-1 mb-0">Riwayat Kegiatan Terlaksana</h2>
            </div>
            <span class="badge bg-light text-muted px-3 py-2 rounded-pill">Total: <?= count($pastEvents) ?> Kegiatan</span>
        </div>
        
        <?php if (empty($pastEvents)): ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-5 text-center">
                    <i class="bi bi-hourglass display-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">Belum ada riwayat kegiatan</p>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($pastEvents as $event): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <?php if (!empty($event['image'])): ?>
                                <div style="height: 180px; overflow: hidden;">
                                    <img src="<?= UPLOAD_URL ?>/events/<?= htmlspecialchars($event['image']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= htmlspecialchars($event['title']) ?>">
                                </div>
                            <?php else: ?>
                                <div style="height: 120px; background: linear-gradient(135deg, #1E293B 0%, #334155 100%);" class="d-flex align-items-center justify-content-center text-white-50">
                                    <i class="bi bi-calendar2-check fs-2 text-warning"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1 rounded-pill small fw-semibold">
                                        <?= htmlspecialchars($event['category'] ?? 'Event') ?>
                                    </span>
                                    <small class="text-muted fw-semibold">
                                        <i class="bi bi-calendar-event me-1 text-orange"></i><?= date('d M Y', strtotime($event['event_date'])) ?>
                                    </small>
                                </div>
                                <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($event['title']) ?></h5>
                                <?php if (!empty($event['description'])): ?>
                                    <p class="text-muted small mb-3 flex-grow-1">
                                        <?= truncate(strip_tags($event['description']), 90) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                                    <span><i class="bi bi-geo-alt me-1 text-orange"></i><?= htmlspecialchars($event['location'] ?? 'Kampus PNP') ?></span>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">Selesai</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
