<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Recruitment.php';

if (!isAdmin()) {
    setFlash('error', 'Akses ditolak.');
    redirect('/dashboard');
}

require_once __DIR__ . '/../../layouts/dashboard_header.php';

$recruitmentModel = new Recruitment();
$stage = $_GET['stage'] ?? 'administrasi';
$applicants = $recruitmentModel->getAll($stage);
$stats = $recruitmentModel->getStats();

$stages = [
    'administrasi' => 'Administrasi',
    'event' => 'Event/Capeng',
    'wawancara' => 'Wawancara',
    'lulus' => 'Lulus',
    'tidak_lulus' => 'Tidak Lulus'
];
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Penerimaan Anggota Baru</h1>
            <p class="text-muted mb-0">Kelola seleksi calon pengurus HMJTKINFO</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <?php foreach ($stages as $key => $label): ?>
            <div class="col">
                <a href="?stage=<?= $key ?>" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm <?= $stage === $key ? 'ring-2 ring-primary' : '' ?>">
                        <div class="card-body">
                            <h6 class="text-muted mb-2" style="font-size: 0.8rem;"><?= strtoupper($label) ?></h6>
                            <h3 class="mb-0 text-dark"><?= $stats[$key] ?? 0 ?></h3>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0">Daftar Pelamar - Tahap <?= $stages[$stage] ?></h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama / NIM</th>
                            <th>Pilihan Divisi</th>
                            <th>Kontak</th>
                            <th>Tanggal Daftar</th>
                            <?php if ($stage === 'event'): ?>
                                <th>Nilai Event</th>
                            <?php elseif ($stage === 'wawancara'): ?>
                                <th>Nilai Wawancara</th>
                            <?php endif; ?>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($applicants)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Belum ada data pelamar di tahap ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($applicants as $applicant): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($applicant['name']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($applicant['nim']) ?></div>
                                    </td>
                                    <td>
                                        <div class="badge bg-primary bg-opacity-10 text-primary mb-1">
                                            <?= htmlspecialchars($applicant['division_choice_1']) ?>
                                        </div>
                                        <?php if ($applicant['division_choice_2']): ?>
                                            <br>
                                            <div class="small text-muted">
                                                2. <?= htmlspecialchars($applicant['division_choice_2']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div><i class="bi bi-whatsapp w-20 text-success"></i> <?= htmlspecialchars($applicant['phone']) ?></div>
                                        <div class="small"><i class="bi bi-envelope w-20"></i> <?= htmlspecialchars($applicant['email']) ?></div>
                                    </td>
                                    <td><?= date('d M Y', strtotime($applicant['created_at'])) ?></td>
                                    
                                    <?php if ($stage === 'event'): ?>
                                        <td>
                                            <span class="<?= $applicant['event_score'] > 0 ? 'text-success fw-bold' : 'text-muted' ?>">
                                                <?= $applicant['event_score'] ?: '-' ?>
                                            </span>
                                        </td>
                                    <?php elseif ($stage === 'wawancara'): ?>
                                        <td>
                                            <span class="<?= $applicant['interview_score'] > 0 ? 'text-success fw-bold' : 'text-muted' ?>">
                                                <?= $applicant['interview_score'] ?: '-' ?>
                                            </span>
                                        </td>
                                    <?php endif; ?>

                                    <td class="text-end">
                                        <a href="view.php?id=<?= $applicant['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            Detail & Aksi
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
