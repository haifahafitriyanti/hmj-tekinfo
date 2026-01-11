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
        <h2 class="h3 mb-4">
            <i class="bi bi-clock-history text-primary me-2"></i>Kegiatan Sebelumnya
        </h2>
        
        <?php if (empty($pastEvents)): ?>
            <div class="card">
                <div class="card-body py-5 text-center">
                    <i class="bi bi-hourglass display-1 text-muted"></i>
                    <p class="text-muted mt-3 mb-0">Belum ada riwayat kegiatan</p>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($pastEvents as $event): ?>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-secondary bg-opacity-10 rounded d-flex flex-column align-items-center justify-content-center p-3" style="width: 70px;">
                                        <span class="fw-bold text-secondary"><?= date('d', strtotime($event['event_date'])) ?></span>
                                        <small class="text-muted"><?= date('M Y', strtotime($event['event_date'])) ?></small>
                                    </div>
                                </div>
                                <div>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary mb-2">
                                        <?= htmlspecialchars($event['category'] ?? 'Event') ?>
                                    </span>
                                    <h5 class="mb-1"><?= htmlspecialchars($event['title']) ?></h5>
                                    <p class="text-muted small mb-0">
                                        <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'TBA') ?>
                                    </p>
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
