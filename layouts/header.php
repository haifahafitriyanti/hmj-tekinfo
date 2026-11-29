<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/config.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDescription ?? 'HMJTKINFO - Himpunan Mahasiswa Jurusan Teknik Informatika' ?>">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= ASSETS_URL ?>/css/style.css" rel="stylesheet">
    
    <?php if (isset($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>">
                <div class="brand-logo-wrapper">
                    <img src="<?= ASSETS_URL ?>/img/logo.png" alt="Logo HMJTKINFO" width="42" height="42" class="brand-logo">
                    <span class="logo-glow-dot"></span>
                </div>
                <div class="d-flex flex-column lh-1">
                    <span class="brand-title"><span class="text-orange">HMJ</span>TKINFO</span>
                    <span class="brand-subtitle">Politeknik Negeri Padang</span>
                </div>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-3 text-orange"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'home' ? 'active' : '' ?>" href="<?= BASE_URL ?>">
                            <i class="bi bi-house me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'about' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/about.php">
                            <i class="bi bi-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'structure' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/structure.php">
                            <i class="bi bi-people me-1"></i>Struktur
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'events' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/events.php">
                            <i class="bi bi-calendar-event me-1"></i>Kegiatan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'gallery' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/gallery.php">
                            <i class="bi bi-images me-1"></i>Galeri
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'wish' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/wish.php">
                            <i class="bi bi-chat-heart me-1"></i>Wish Wall
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($currentPage ?? '') === 'contact' ? 'active' : '' ?>" href="<?= BASE_URL ?>/pages/contact.php">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-2">
                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center gap-2 py-2 px-3" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php 
                                $userAvatar = getCurrentUser()['avatar'] ?? null;
                                if ($userAvatar): 
                                ?>
                                    <img src="<?= BASE_URL ?>/uploads/avatars/<?= $userAvatar ?>" class="rounded-circle" style="width: 26px; height: 26px; object-fit: cover;">
                                <?php else: ?>
                                    <i class="bi bi-person-circle fs-5"></i>
                                <?php endif; ?>
                                <span class="d-none d-sm-inline fw-semibold"><?= htmlspecialchars(getCurrentUser()['name']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 animate-slide-in rounded-3 mt-2" aria-labelledby="userMenu">
                                <li><div class="dropdown-header text-uppercase small fw-bold">Menu Akun</div></li>
                                <?php if (isAdmin()): ?>
                                    <li><a class="dropdown-item py-2" href="<?= BASE_URL ?>/dashboard"><i class="bi bi-speedometer2 text-orange me-2"></i>Dashboard Admin</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item py-2" href="<?= BASE_URL ?>/dashboard/profile.php"><i class="bi bi-person text-orange me-2"></i>Profil Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/auth/login.php" class="btn btn-primary btn-login px-4 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages -->
    <?php if ($flash = getFlash()): ?>
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999; margin-top: 80px;">
        <div class="toast show align-items-center text-white bg-<?= $flash['type'] ?> border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <main>
