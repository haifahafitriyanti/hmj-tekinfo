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
        'Divisi Minat Bakat' => 'Bidang Minat Bakat',
        'Divisi Danus' => 'Bidang Danus'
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
$divisionOrder = ['Pengurus Inti', 'Bidang Psdm', 'Bidang Humas', 'Bidang Kominfo', 'Bidang Minat Bakat', 'Bidang Danus'];
uksort($grouped, function($a, $b) use ($divisionOrder) {
    $posA = array_search($a, $divisionOrder);
    $posB = array_search($b, $divisionOrder);
    if ($posA === false) $posA = 999;
    if ($posB === false) $posB = 999;
    return $posA - $posB;
});


$extraCss = '
<style>
    /* Org Chart Connectors */
    :root {
        --org-line-color: #fd7e14; /* Orange color */
        --org-line-width: 2px;
    }

    .org-level-1 {
        position: relative;
        padding-bottom: 40px;
    }

    /* Vertical line connecting Level 1 (Ketua/Wakil) to Level 2 */
    .org-level-1::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        width: var(--org-line-width);
        height: 40px;
        background-color: var(--org-line-color);
        transform: translateX(-50%);
    }

    /* Horizontal line connecting Ketua and Wakil */
    .org-level-1 .row::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 25%; /* Middle of first col (approx) */
        right: 25%; /* Middle of last col (approx) */
        height: var(--org-line-width);
        background-color: var(--org-line-color);
        z-index: -1;
        display: none; /* Hidden by default, enable if we want line BEHIND them */
    }

    .org-level-2 {
        position: relative;
        padding-top: 20px;
    }

    /* Horizontal line spreading across Level 2 */
    .org-level-2::before {
        content: "";
        position: absolute;
        top: 0;
        left: 12.5%; /* Adjust based on column width/count */
        right: 12.5%;
        height: var(--org-line-width);
        background-color: var(--org-line-color);
    }

    /* Vertical line from Level 1 connector */
    .org-level-2::after {
        content: "";
        position: absolute;
        top: -40px; /* Connect to Level 1 */
        left: 50%;
        width: var(--org-line-width);
        height: 40px; /* Matches Level 1 padding-bottom */
        background-color: var(--org-line-color);
        transform: translateX(-50%);
        display: none; /* Redundant if Level 1 has down line */
    }

    /* Vertical lines for each item in Level 2 */
    .org-node-wrapper {
        position: relative;
    }

    .org-node-wrapper::before {
        content: "";
        position: absolute;
        top: -20px; /* Distance to horizontal line */
        left: 50%;
        width: var(--org-line-width);
        height: 20px;
        background-color: var(--org-line-color);
        transform: translateX(-50%);
    }

    /* Adjust for mobile */
    @media (max-width: 991px) {
        .org-level-1::after, 
        .org-level-2::before,
        .org-node-wrapper::before {
            display: none;
        }
        .org-level-1 {
            padding-bottom: 0;
        }
        .org-level-2 {
            padding-top: 0;
        }
    }
</style>
';

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Page Header -->
<section class="section bg-white pb-3">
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

<?php
// Extract Pengurus Inti
$pengurusInti = $grouped['Pengurus Inti'] ?? [];
unset($grouped['Pengurus Inti']); // Remove from tabs

// Helper function to find member by position
function findByPosition($members, $keyword) {
    foreach ($members as $m) {
        if (stripos($m['position'], $keyword) !== false) return $m;
    }
    return null;
}

// Separate specific roles
$ketua = null;
$wakil = null;
$others = [];

foreach ($pengurusInti as $m) {
    $pos = strtolower($m['position']);
    if ($pos === 'ketua' || strpos($pos, 'ketua umum') !== false) {
        $ketua = $m;
    } elseif ($pos === 'wakil ketua' || strpos($pos, 'wakil') !== false) {
        $wakil = $m;
    } else {
        $others[] = $m;
    }
}
?>

<!-- Pengurus Inti Section -->
<section class="section pb-4">
    <div class="container">
        
        <!-- Row 1: Ketua & Wakil -->
        <div class="org-level-1">
            <div class="row justify-content-center">
                <?php if ($ketua): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-card h-100 transform-hover position-relative bg-white shadow-sm border-0" 
                         style="z-index: 2;"
                         data-name="<?= htmlspecialchars($ketua['name']) ?>"
                         data-position="<?= htmlspecialchars($ketua['position']) ?>"
                         data-division="Pengurus Inti"
                         data-angkatan="<?= htmlspecialchars($ketua['angkatan'] ?? '-') ?>"
                         data-photo="<?= htmlspecialchars($ketua['photo'] ?? '') ?>">
                        <?php if ($ketua['photo']): ?>
                            <img src="<?= BASE_URL ?>/uploads/members/<?= $ketua['photo'] ?>" alt="<?= htmlspecialchars($ketua['name']) ?>">
                        <?php else: ?>
                            <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 350px;">
                                <i class="bi bi-person display-1 text-primary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="team-card-body text-center">
                            <h4 class="team-card-name"><?= htmlspecialchars($ketua['name']) ?></h4>
                            <div class="team-card-position text-primary fw-bold mb-2"><?= htmlspecialchars($ketua['position']) ?></div>
                            <div class="team-card-division small text-muted">
                                <i class="bi bi-mortarboard me-1"></i><?= htmlspecialchars($ketua['angkatan'] ?? '-') ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($wakil): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-card h-100 transform-hover position-relative bg-white shadow-sm border-0" 
                         style="z-index: 2;"
                         data-name="<?= htmlspecialchars($wakil['name']) ?>"
                         data-position="<?= htmlspecialchars($wakil['position']) ?>"
                         data-division="Pengurus Inti"
                         data-angkatan="<?= htmlspecialchars($wakil['angkatan'] ?? '-') ?>"
                         data-photo="<?= htmlspecialchars($wakil['photo'] ?? '') ?>">
                        <?php if ($wakil['photo']): ?>
                            <img src="<?= BASE_URL ?>/uploads/members/<?= $wakil['photo'] ?>" alt="<?= htmlspecialchars($wakil['name']) ?>">
                        <?php else: ?>
                            <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 350px;">
                                <i class="bi bi-person display-1 text-primary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="team-card-body text-center">
                            <h4 class="team-card-name"><?= htmlspecialchars($wakil['name']) ?></h4>
                            <div class="team-card-position text-primary fw-bold mb-2"><?= htmlspecialchars($wakil['position']) ?></div>
                            <div class="team-card-division small text-muted">
                                <i class="bi bi-mortarboard me-1"></i><?= htmlspecialchars($wakil['angkatan'] ?? '-') ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Horizontal connector between Ketua and Wakil -->
             <?php if ($ketua && $wakil): ?>
            <div class="d-none d-lg-block" style="position: absolute; top: 50%; left: 33%; right: 33%; border-top: 2px dashed var(--org-line-color); z-index: 0;"></div>
            <?php endif; ?>
        </div>

        <!-- Row 2: Sekretaris & Bendahara -->
        <?php if (!empty($others)): ?>
        <div class="org-level-2">
            <div class="row justify-content-center">
                <?php foreach ($others as $member): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 org-node-wrapper">
                        <div class="team-card h-100 shadow-sm border-0"
                             data-name="<?= htmlspecialchars($member['name']) ?>"
                             data-position="<?= htmlspecialchars($member['position']) ?>"
                             data-division="Pengurus Inti"
                             data-angkatan="<?= htmlspecialchars($member['angkatan'] ?? '-') ?>"
                             data-photo="<?= htmlspecialchars($member['photo'] ?? '') ?>">
                            <?php if ($member['photo']): ?>
                                <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                            <?php else: ?>
                                <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i class="bi bi-person display-1 text-primary"></i>
                                </div>
                            <?php endif; ?>
                            <div class="team-card-body text-center">
                                <h5 class="team-card-name"><?= htmlspecialchars($member['name']) ?></h5>
                                <div class="team-card-position"><?= htmlspecialchars($member['position']) ?></div>
                                <div class="team-card-division small">
                                    <i class="bi bi-mortarboard me-1"></i><?= htmlspecialchars($member['angkatan'] ?? '-') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>


<!-- Division Tabs -->
<section class="section pt-0">
    <div class="container">
        <!-- Tab Navigation -->
        <ul class="nav nav-pills justify-content-center mb-5" id="structureTabs" role="tablist">
            <?php 
            $displayDivisions = ['Bidang Komdis', 'Bidang Psdm', 'Bidang Humas', 'Bidang Kominfo', 'Bidang Minat Bakat', 'Bidang Danus'];
            $index = 0;
            foreach ($displayDivisions as $division): 
                $divisionMembers = $grouped[$division] ?? [];
                // Generate a safe ID for the tab
                $tabId = 'tab-' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $division));
            ?>
                <li class="nav-item m-1" role="presentation">
                    <button class="nav-link <?= $index === 0 ? 'active' : '' ?> rounded-pill px-4" 
                            id="<?= $tabId ?>-btn" 
                            data-bs-toggle="pill" 
                            data-bs-target="#<?= $tabId ?>" 
                            type="button" 
                            role="tab" 
                            aria-selected="<?= $index === 0 ? 'true' : 'false' ?>">
                        <?= htmlspecialchars($division) ?>
                    </button>
                </li>
            <?php 
                $index++;
            endforeach; 
            ?>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="structureTabContent">
            <?php 
            $index = 0;
            foreach ($displayDivisions as $division): 
                $divisionMembers = $grouped[$division] ?? [];
                $tabId = 'tab-' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '-', $division));
                // Separate Head and Others
                $divHead = null;
                $divOthers = [];
                
                // First pass: Find the specific Leader
                foreach ($divisionMembers as $m) {
                    $pos = strtolower($m['position']);
                    // Strict check for Ketua/Head/Koordinator (excluding Wakil)
                    if (
                        ($pos === 'ketua' || $pos === 'head' || $pos === 'koordinator') ||
                        (strpos($pos, 'ketua') !== false && strpos($pos, 'wakil') === false) ||
                        (strpos($pos, 'head') !== false && strpos($pos, 'vice') === false)
                    ) {
                        $divHead = $m;
                        break; // Stop after finding the first leader
                    }
                }

                // Second pass: Separate the rest
                foreach ($divisionMembers as $m) {
                    if ($divHead && $m['id'] === $divHead['id']) {
                        continue;
                    }
                    $divOthers[] = $m;
                }
            ?>
                <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>" id="<?= $tabId ?>" role="tabpanel">
                    <?php if (empty($divisionMembers)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-people display-4 text-muted mb-3 d-block"></i>
                            <p class="text-muted">Belum ada anggota di <?= htmlspecialchars($division) ?></p>
                        </div>
                    <?php else: ?>
                        
                        <!-- Division Head -->
                        <?php if ($divHead): ?>
                        <div class="row justify-content-center mb-5">
                            <div class="col-lg-4 col-md-6">
                                <div class="team-card h-100 transform-hover position-relative bg-white shadow-sm border-0" 
                                     style="z-index: 2;"
                                     data-name="<?= htmlspecialchars($divHead['name']) ?>"
                                     data-position="<?= htmlspecialchars($divHead['position']) ?>"
                                     data-division="<?= htmlspecialchars($division) ?>"
                                     data-angkatan="<?= htmlspecialchars($divHead['angkatan'] ?? '-') ?>"
                                     data-photo="<?= htmlspecialchars($divHead['photo'] ?? '') ?>">
                                    <?php if ($divHead['photo']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/members/<?= $divHead['photo'] ?>" alt="<?= htmlspecialchars($divHead['name']) ?>">
                                    <?php else: ?>
                                        <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 350px;">
                                            <i class="bi bi-person display-1 text-primary"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="team-card-body text-center">
                                        <h4 class="team-card-name"><?= htmlspecialchars($divHead['name']) ?></h4>
                                        <div class="team-card-position text-primary fw-bold mb-2"><?= htmlspecialchars($divHead['position']) ?></div>
                                        <div class="team-card-division small text-muted">
                                            <i class="bi bi-mortarboard me-1"></i><?= htmlspecialchars($divHead['angkatan'] ?? '-') ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Connector to members below -->
                                <?php if (!empty($divOthers)): ?>
                                <div class="d-none d-lg-block" style="position: absolute; bottom: -40px; left: 50%; width: 2px; height: 40px; background-color: var(--org-line-color); transform: translateX(-50%);"></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Other Members -->
                        <?php if (!empty($divOthers)): ?>
                        <div class="org-level-2 position-relative">
                            <!-- Horizontal line for division members -->
                            <?php if ($divHead && count($divOthers) > 1): ?>
                            <div class="d-none d-lg-block" style="position: absolute; top: 0; left: 15%; right: 15%; height: 2px; background-color: var(--org-line-color);"></div>
                            <?php endif; ?>

                            <div class="row g-4 justify-content-center pt-4">
                                <?php foreach ($divOthers as $member): ?>
                                    <div class="col-lg-3 col-md-4 col-sm-6 position-relative">
                                        <!-- Vertical connector for each member -->
                                        <?php if ($divHead): ?>
                                        <div class="d-none d-lg-block" style="position: absolute; top: -24px; left: 50%; width: 2px; height: 24px; background-color: var(--org-line-color); transform: translateX(-50%);"></div>
                                        <?php endif; ?>

                                        <div class="team-card h-100 shadow-sm border-0"
                                             data-name="<?= htmlspecialchars($member['name']) ?>"
                                             data-position="<?= htmlspecialchars($member['position']) ?>"
                                             data-division="<?= htmlspecialchars($division) ?>"
                                             data-angkatan="<?= htmlspecialchars($member['angkatan'] ?? '-') ?>"
                                             data-photo="<?= htmlspecialchars($member['photo'] ?? '') ?>">
                                            <?php if ($member['photo']): ?>
                                                <img src="<?= BASE_URL ?>/uploads/members/<?= $member['photo'] ?>" alt="<?= htmlspecialchars($member['name']) ?>">
                                            <?php else: ?>
                                                <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 220px;">
                                                    <i class="bi bi-person display-1 text-primary"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div class="team-card-body text-center">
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
                        <?php endif; ?>

                    <?php endif; ?>
                </div>
            <?php 
                $index++;
            endforeach; 
            ?>
        </div>
    </div>
</section>

<!-- Member Detail Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body p-0">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3 bg-white p-2 rounded-circle opacity-100 shadow-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="card border-0">
                    <div class="row g-0">
                        <div class="col-md-6 bg-light d-flex align-items-center justify-content-center" style="min-height: 300px;">
                            <img id="modalMemberPhoto" src="" alt="" class="img-fluid object-fit-cover w-100 h-100" style="max-height: 400px;">
                            <div id="modalMemberNoPhoto" class="d-none text-center p-5">
                                <i class="bi bi-person display-1 text-primary mb-3"></i>
                                <p class="text-muted">Tidak ada foto</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-body p-4 d-flex flex-column justify-content-center h-100">
                                <span class="badge bg-primary w-fit-content mb-3" id="modalMemberDivision">Division</span>
                                <h3 class="card-title fw-bold mb-1" id="modalMemberName">Name</h3>
                                <p class="text-primary fw-bold mb-3" id="modalMemberPosition">Position</p>
                                
                                <div class="d-flex align-items-center mb-2 text-muted">
                                    <i class="bi bi-mortarboard me-2"></i>
                                    <span>Angkatan <span id="modalMemberAngkatan">202x</span></span>
                                </div>
                                
                                <hr class="my-4 opacity-10">
                                
                                <div class="d-flex gap-2">
                                    <span class="badge bg-light text-dark border"><i class="bi bi-instagram me-1"></i>Instagram</span>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-linkedin me-1"></i>LinkedIn</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$extraJs = '
<script>
    document.addEventListener(\'DOMContentLoaded\', function() {
        const memberModal = new bootstrap.Modal(document.getElementById(\'memberModal\'));
        const memberCards = document.querySelectorAll(\'.team-card\');

        memberCards.forEach(card => {
            card.style.cursor = \'pointer\'; // Add visual cue
            card.addEventListener(\'click\', function() {
                const data = this.dataset;
                
                // Update Modal Content
                document.getElementById(\'modalMemberName\').textContent = data.name;
                document.getElementById(\'modalMemberPosition\').textContent = data.position;
                document.getElementById(\'modalMemberDivision\').textContent = data.division;
                document.getElementById(\'modalMemberAngkatan\').textContent = data.angkatan || \'-\';
                
                const photoImg = document.getElementById(\'modalMemberPhoto\');
                const noPhotoDiv = document.getElementById(\'modalMemberNoPhoto\');
                
                if (data.photo) {
                    photoImg.src = \''. BASE_URL .'/uploads/members/\' + data.photo;
                    photoImg.classList.remove(\'d-none\');
                    noPhotoDiv.classList.add(\'d-none\');
                } else {
                    photoImg.classList.add(\'d-none\');
                    noPhotoDiv.classList.remove(\'d-none\');
                }

                memberModal.show();
            });
        });
    });
</script>
';
require_once __DIR__ . '/../layouts/footer.php'; 
?>
