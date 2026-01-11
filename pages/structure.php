<?php
$currentPage = 'structure';
$pageTitle = 'Struktur Organisasi';

require_once __DIR__ . '/../config/config.php';

$memberModel = new Member();
$members = $memberModel->getStructure();

// Group by division
$grouped = [];
foreach ($members as $member) {
    $division = $member['division'] ?? 'Lainnya';
    
    // Map legacy names to new names
    $map = [
        'Divisi Akademik' => 'Bidang Psdm',
        'Divisi Humas' => 'Bidang Humas',
        'Divisi Media' => 'Bidang Kominfo',
        'Divisi Minat Bakat' => 'Bidang Minat Bakat'
    ];
    
    if (isset($map[$division])) {
        $division = $map[$division];
        $member['division'] = $division; // Update member data for consistency
    }

    if (!isset($grouped[$division])) {
        $grouped[$division] = [];
    }
    $grouped[$division][] = $member;
}

// Order divisions
$divisionOrder = ['Pengurus Inti', 'Bidang Psdm', 'Bidang Humas', 'Bidang Kominfo', 'Bidang Minat Bakat'];
uksort($grouped, function($a, $b) use ($divisionOrder) {
    $posA = array_search($a, $divisionOrder);
    $posB = array_search($b, $divisionOrder);
    if ($posA === false) $posA = 999;
    if ($posB === false) $posB = 999;
    return $posA - $posB;
});

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Page Header -->
<section class="section bg-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="section-title text-center">Struktur Organisasi</h1>
                <p class="section-subtitle mx-auto">
                    Kenali para pengurus HMJTKINFO yang berdedikasi untuk kemajuan organisasi
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Structure Content -->
<?php foreach ($grouped as $division => $divisionMembers): ?>
<section class="section <?= $division === 'Pengurus Inti' ? '' : 'bg-white' ?>">
    <div class="container">
        <h2 class="h3 mb-4 text-center">
            <i class="bi bi-diagram-3 text-primary me-2"></i><?= htmlspecialchars($division) ?>
        </h2>
        
        <div class="row g-4 justify-content-center">
            <?php foreach ($divisionMembers as $member): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="team-card">
                        <?php if ($member['photo']): ?>
                            <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                        <?php else: ?>
                            <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="bi bi-person display-1 text-primary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="team-card-body">
                            <h5 class="team-card-name"><?= htmlspecialchars($member['name']) ?></h5>
                            <div class="team-card-position"><?= htmlspecialchars($member['position'] ?? 'Anggota') ?></div>
                            <div class="team-card-division small">
                                <i class="bi bi-mortarboard me-1"></i><?= htmlspecialchars($member['angkatan'] ?? '-') ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endforeach; ?>

<?php if (empty($grouped)): ?>
<section class="section">
    <div class="container">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-people"></i>
            </div>
            <h4 class="empty-state-title">Belum Ada Data</h4>
            <p class="empty-state-text">Data struktur organisasi belum tersedia.</p>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
