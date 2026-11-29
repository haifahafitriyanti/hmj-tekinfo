<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/Recruitment.php';
require_once __DIR__ . '/../../models/Member.php';

if (!isAdmin()) {
    setFlash('error', 'Akses ditolak.');
    redirect('/dashboard');
}

$recruitmentId = $_GET['id'] ?? null;
$recruitmentModel = new Recruitment();

if (!$recruitmentId) {
    setFlash('error', 'ID tidak valid.');
    redirect('/dashboard/recruitment');
}

$applicant = $recruitmentModel->find($recruitmentId);

if (!$applicant) {
    setFlash('error', 'Data tidak ditemukan.');
    redirect('/dashboard/recruitment');
}

// Handle Form Submission (Update Status/Score)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $notes = sanitize($_POST['notes'] ?? '');
    
    if ($action === 'update_score') {
        $eventScore = (int)($_POST['event_score'] ?? $applicant['event_score']);
        $interviewScore = (int)($_POST['interview_score'] ?? $applicant['interview_score']);
        
        if ($recruitmentModel->updateScores($recruitmentId, $eventScore, $interviewScore)) {
            setFlash('success', 'Nilai berhasil diperbarui.');
        } else {
            setFlash('error', 'Gagal memperbarui nilai.');
        }
    } else {
        // Status transitions
        $nextStage = '';
        if ($action === 'pass_admin') $nextStage = 'event';
        elseif ($action === 'pass_event') $nextStage = 'wawancara';
        elseif ($action === 'pass_final') $nextStage = 'lulus';
        elseif ($action === 'fail') $nextStage = 'tidak_lulus';
        
        if ($nextStage) {
            if ($recruitmentModel->updateStage($recruitmentId, $nextStage, $notes)) {
                setFlash('success', "Status berhasil diubah menjadi: " . strtoupper(str_replace('_', ' ', $nextStage)));
                
                // If passed final, create Member automatically
                if ($nextStage === 'lulus') {
                    $memberModel = new Member();
                    if (!$memberModel->nimExists($applicant['nim'])) {
                        $memberData = [
                            'user_id' => $applicant['user_id'],
                            'nim' => $applicant['nim'],
                            'name' => $applicant['name'],
                            'phone' => $applicant['phone'],
                            'address' => '-', // Default
                            'division' => $applicant['division_choice_1'], // Assign to first choice
                            'position' => 'Anggota',
                            'angkatan' => date('Y'),
                            'photo' => '',
                            'status' => 'active'
                        ];
                        $memberModel->create($memberData);
                        setFlash('success', 'Status LULUS! Data kandidat otomatis ditambahkan ke daftar Anggota.');
                    }
                }
            } else {
                setFlash('error', 'Gagal mengubah status.');
            }
        }
    }
    
    // Refresh data or redirect
    redirect('/dashboard/recruitment/view.php?id=' . $recruitmentId);
}

$breadcrumb = [
    ['title' => 'Penerimaan', 'url' => BASE_URL . '/dashboard/recruitment'],
    ['title' => $applicant['name']]
];

require_once __DIR__ . '/../../layouts/dashboard_header.php';

?>

<div class="container-fluid p-0">
    <div class="row g-4">
        <!-- Applicant Info -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Diri</h5>
                    <span class="badge bg-primary"><?= strtoupper($applicant['stage']) ?></span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3 text-muted">Nama Lengkap</div>
                        <div class="col-md-9 fw-bold"><?= htmlspecialchars($applicant['name']) ?></div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-3 text-muted">NIM</div>
                        <div class="col-md-9"><?= htmlspecialchars($applicant['nim']) ?></div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-3 text-muted">Kontak</div>
                        <div class="col-md-9">
                            <div><?= htmlspecialchars($applicant['email']) ?></div>
                            <div><?= htmlspecialchars($applicant['phone']) ?></div>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-3 text-muted">Pilihan Divisi</div>
                        <div class="col-md-9">
                            <ol class="ps-3 mb-0">
                                <li class="fw-bold text-primary"><?= htmlspecialchars($applicant['division_choice_1']) ?></li>
                                <li><?= htmlspecialchars($applicant['division_choice_2'] ?: '-') ?></li>
                            </ol>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-3 text-muted">Alasan Bergabung</div>
                        <div class="col-md-9 bg-light p-3 rounded">
                            <?= nl2br(htmlspecialchars($applicant['reason'])) ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 text-muted">Berkas CV</div>
                        <div class="col-md-9">
                            <a href="<?= UPLOAD_URL ?>/recruitment/<?= $applicant['cv_file'] ?>" target="_blank" class="btn btn-outline-secondary">
                                <i class="bi bi-file-pdf me-2"></i>Lihat CV
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scoring Area (Only for relevant stages) -->
            <?php if (in_array($applicant['stage'], ['event', 'wawancara'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Penilaian</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_score">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nilai Event / Keaktifan (0-100)</label>
                                <input type="number" class="form-control" name="event_score" min="0" max="100" 
                                       value="<?= $applicant['event_score'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nilai Wawancara (0-100)</label>
                                <input type="number" class="form-control" name="interview_score" min="0" max="100" 
                                       value="<?= $applicant['interview_score'] ?>">
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Action Panel -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Aksi / Keputusan</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Catatan Tambahan (Opsional)</label>
                            <textarea class="form-control" name="notes" rows="3"><?= htmlspecialchars($applicant['notes'] ?? '') ?></textarea>
                            <div class="form-text">Catatan ini dapat dilihat oleh peserta.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <?php if ($applicant['stage'] === 'administrasi'): ?>
                                <button type="submit" name="action" value="pass_admin" class="btn btn-success" onclick="return confirm('Loloskan ke tahap Event?')">
                                    <i class="bi bi-check-circle me-2"></i>Lolos Administrasi
                                </button>
                            <?php elseif ($applicant['stage'] === 'event'): ?>
                                <button type="submit" name="action" value="pass_event" class="btn btn-info text-white" onclick="return confirm('Loloskan ke tahap Wawancara?')">
                                    <i class="bi bi-check-circle me-2"></i>Lolos ke Wawancara
                                </button>
                            <?php elseif ($applicant['stage'] === 'wawancara'): ?>
                                <button type="submit" name="action" value="pass_final" class="btn btn-success" onclick="return confirm('Nyatakan LULUS menjadi anggota?')">
                                    <i class="bi bi-award me-2"></i>Nyatakan LULUS
                                </button>
                            <?php endif; ?>

                            <?php if (!in_array($applicant['stage'], ['lulus', 'tidak_lulus'])): ?>
                                <button type="submit" name="action" value="fail" class="btn btn-outline-danger" onclick="return confirm('Nyatakan TIDAK LULUS?')">
                                    <i class="bi bi-x-circle me-2"></i>Gugurkan / Tidak Lulus
                                </button>
                            <?php endif; ?>
                            
                            <?php if ($applicant['stage'] === 'lulus'): ?>
                                <div class="alert alert-success mt-3 mb-0">
                                    <i class="bi bi-check-circle-fill me-2"></i>Peserta telah LULUUS.
                                </div>
                            <?php elseif ($applicant['stage'] === 'tidak_lulus'): ?>
                                <div class="alert alert-danger mt-3 mb-0">
                                    <i class="bi bi-x-circle-fill me-2"></i>Peserta TIDAK LULUS.
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/dashboard_footer.php'; ?>
