<?php
$currentPage = 'about';
$pageTitle = 'Tentang Kami';

require_once __DIR__ . '/../config/config.php';

$memberModel = new Member();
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

require_once __DIR__ . '/../layouts/header.php';
?>

<div style="height: 80px;"></div>

<!-- Page Header -->
<section class="section bg-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="section-title text-center">Tentang HMJTEKINFO</h1>
                <p class="section-subtitle mx-auto">
                    Mengenal lebih dekat Himpunan Mahasiswa Jurusan Teknologi Informasi
                </p>
            </div>
        </div>
    </div>
</section>

<!-- About Content (History) -->
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="h3 mb-4 text-center">Sejarah Organisasi</h2>
                <style>
                    .timeline-item {
                        padding-left: 30px;
                        position: relative;
                        margin-bottom: 30px;
                        border-left: 2px solid #e9ecef;
                        height: 100%; /* Ensure full height for grid */
                    }
                    .timeline-item::before {
                        content: '';
                        position: absolute;
                        left: -6px;
                        top: 0;
                        width: 10px;
                        height: 10px;
                        border-radius: 50%;
                        background: #fd7e14;
                    }
                    .timeline-date {
                        font-size: 0.75rem;
                        font-weight: 700;
                        color: #fd7e14;
                        text-transform: uppercase;
                        margin-bottom: 5px;
                        letter-spacing: 1px;
                    }
                    .timeline-title {
                        font-size: 1.1rem;
                        font-weight: 700;
                        margin-bottom: 8px;
                        color: #000;
                    }
                    .timeline-text {
                        color: #6c757d;
                        font-size: 0.95rem;
                        line-height: 1.6;
                    }
                </style>

                <div class="timeline mt-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="timeline-item">
                                <div class="timeline-date">September 2005</div>
                                <h4 class="timeline-title">Awal Pendirian</h4>
                                <p class="timeline-text">
                                    Jurusan Teknologi Informasi di Politeknik Negeri Padang resmi berdiri pada bulan September 2005. Angkatan pertama ini terdiri dari sekitar 90 mahasiswa yang terbagi dalam Program Studi Manajemen Informatika dan Teknik Komputer, menjadi pionir yang meletakkan batu pertama sejarah jurusan ini.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="timeline-item">
                                <div class="timeline-date">November 2005</div>
                                <h4 class="timeline-title">Kelahiran Organisasi</h4>
                                <p class="timeline-text">
                                    Hanya dua bulan setelah perkuliahan dimulai, kesadaran akan pentingnya wadah pemersatu mulai tumbuh. Mahasiswa Teknologi Informasi merasa perlu adanya organisasi yang dapat menyalurkan aspirasi dan kreativitas mereka. Dengan dukungan Dewan Legislatif Mahasiswa (DLM) dan Badan Eksekutif Mahasiswa (BEM), lahirlah <strong>Himpunan Mahasiswa Teknologi Informasi (HMTI)</strong> yang juga dikenal sebagai <em>Information Student Community (ITSC)</em>.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="timeline-item">
                                <div class="timeline-date">Fase Perintis</div>
                                <h4 class="timeline-title">Kepemimpinan Awal</h4>
                                <p class="timeline-text">
                                    Pada masa awal ini, struktur organisasi mulai dibentuk untuk pertama kalinya. Kepemimpinan perdana ditunjuk melalui musyawarah mahasiswa Teknologi Informasi. Meskipun belum melalui mekanisme pemilihan raya yang kompleks, semangat untuk membangun fondasi organisasi sangat kuat dirasakan oleh seluruh civitas akademika jurusan.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="timeline-item">
                                <div class="timeline-date">Tahun Kedua</div>
                                <h4 class="timeline-title">Pertumbuhan dan Demokrasi</h4>
                                <p class="timeline-text">
                                    Seiring bertambahnya jumlah mahasiswa dengan masuknya angkatan kedua, dinamika organisasi menjadi lebih hidup. Kebutuhan akan regenerasi kepemimpinan yang lebih terstruktur mulai dirasakan. Badan Pemilihan Umum (BPU) Himpunan dibentuk untuk pertama kalinya, menandai dimulainya era demokrasi di lingkungan Himpunan Mahasiswa Teknologi Informasi dengan melibatkan partisipasi aktif seluruh mahasiswa.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="timeline-item">
                                <div class="timeline-date">Masa Kini</div>
                                <h4 class="timeline-title">Berkembang Hingga Sekarang</h4>
                                <p class="timeline-text">
                                    Dari HMTI, organisasi ini terus berevolusi dan mematangkan diri menjadi <strong>HMJTEKINFO</strong>. Tradisi regenerasi kepemimpinan terus dijaga melalui Pemilihan Raya (Pemira) setiap tahunnya. HMJ Tekinfo kini aktif menyelenggarakan berbagai kegiatan akademik dan non-akademik, menjadi wadah vital bagi pengembangan soft skill, kepemimpinan, dan solidaritas mahasiswa Teknologi Informasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission Section -->
<section class="section bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Vision -->
            <div class="col-lg-4">
                <div class="card border-0 bg-primary text-white h-100">
                    <div class="card-body p-4">
                        <h3 class="mb-4"><i class="bi bi-bullseye me-2"></i>Visi</h3>
                        <p class="lead">
                            Menjadikan Himpunan Mahasiswa Jurusan Teknologi Informasi Politeknik Negeri Padang sebagai organisasi yang aktif, inovatif, dan profesional dalam mewadahi aspirasi serta mengembangkan potensi mahasiswa di bidang akademik dan nonakademik.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Mission -->
            <div class="col-lg-8">
                <div class="mb-4">
                     <h2 class="h3 mb-0">Misi Kami</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <div class="stats-icon mx-auto mb-3">
                                    <i class="bi bi-book"></i>
                                </div>
                                <h5>Akademik</h5>
                                <p class="text-muted mb-0">Meningkatkan prestasi akademik mahasiswa melalui kegiatan pembelajaran dan diskusi</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <div class="stats-icon mx-auto mb-3">
                                    <i class="bi bi-lightbulb"></i>
                                </div>
                                <h5>Kreativitas</h5>
                                <p class="text-muted mb-0">Mengembangkan kreativitas dan inovasi mahasiswa dalam bidang teknologi</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <div class="stats-icon mx-auto mb-3">
                                    <i class="bi bi-people"></i>
                                </div>
                                <h5>Kebersamaan</h5>
                                <p class="text-muted mb-0">Membangun solidaritas dan kekeluargaan antar mahasiswa</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 text-center">
                            <div class="card-body p-4">
                                <div class="stats-icon mx-auto mb-3">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                </div>
                                <h5>Pengabdian</h5>
                                <p class="text-muted mb-0">Berkontribusi positif kepada masyarakat melalui teknologi informasi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title">Nilai-Nilai Kami</h2>
                <p class="section-subtitle">
                    Prinsip yang menjadi landasan setiap kegiatan dan program kerja HMJTKINFO.
                </p>
                
                <div class="d-flex gap-3 mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded p-3">
                            <i class="bi bi-check2-circle text-primary fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h5>Integritas</h5>
                        <p class="text-muted mb-0">Menjunjung tinggi kejujuran dan tanggung jawab dalam setiap tindakan</p>
                    </div>
                </div>
                
                <div class="d-flex gap-3 mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded p-3">
                            <i class="bi bi-gear text-primary fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h5>Profesionalisme</h5>
                        <p class="text-muted mb-0">Bekerja dengan standar kualitas tinggi dan dedikasi penuh</p>
                    </div>
                </div>
                
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded p-3">
                            <i class="bi bi-rocket text-primary fs-4"></i>
                        </div>
                    </div>
                    <div>
                        <h5>Inovasi</h5>
                        <p class="text-muted mb-0">Selalu mencari cara baru untuk berkembang dan memberikan dampak positif</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bg-primary rounded-4 p-5 text-center text-white">
                    <i class="bi bi-mortarboard-fill display-1 mb-4"></i>
                    <h3>Bergabunglah Bersama Kami</h3>
                    <p class="opacity-75 mb-4">Jadilah bagian dari keluarga besar HMJTKINFO</p>
                    <?php if (!$isAlreadyMember): ?>
                    <a href="<?= BASE_URL ?>/pages/recruitment/index.php" class="btn btn-light">
                        <i class="bi bi-person-plus me-2"></i>Gabung Sekarang
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
