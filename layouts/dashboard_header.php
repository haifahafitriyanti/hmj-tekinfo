<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/config.php';
}
Auth::requireLogin();
$user = getCurrentUser();

$messageModelForNav = new Message();
$unreadMessagesCount = $messageModelForNav->countUnread();
$recentUnreadMessages = $messageModelForNav->getUnread(5);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - Dashboard ' . APP_NAME : 'Dashboard ' . APP_NAME ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= ASSETS_URL ?>/css/style.css" rel="stylesheet">
    
    <?php if (isset($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="<?= ASSETS_URL ?>/img/logo.png" alt="Logo" width="34" height="34" class="me-2">
            <span><span class="text-orange">HMJ</span>TKINFO</span>
        </div>
        
        <div class="sidebar-section-title">Menu Utama</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard" class="sidebar-menu-link <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
        
        <?php if (isAdmin()): ?>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section-title">Manajemen Data</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/members" class="sidebar-menu-link <?= ($currentPage ?? '') === 'members' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i>
                    <span>Anggota</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/recruitment" class="sidebar-menu-link <?= ($currentPage ?? '') === 'recruitment' ? 'active' : '' ?>">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>Penerimaan</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/messages" class="sidebar-menu-link <?= ($currentPage ?? '') === 'messages' ? 'active' : '' ?>">
                    <i class="bi bi-chat-dots-fill"></i>
                    <span>Pesan Masuk</span>
                    <?php if ($unreadMessagesCount > 0): ?>
                        <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.65rem;"><?= $unreadMessagesCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/events" class="sidebar-menu-link <?= ($currentPage ?? '') === 'events' ? 'active' : '' ?>">
                    <i class="bi bi-calendar-event"></i>
                    <span>Kegiatan</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/attendance" class="sidebar-menu-link <?= ($currentPage ?? '') === 'attendance' ? 'active' : '' ?>">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Absensi</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/announcements" class="sidebar-menu-link <?= ($currentPage ?? '') === 'announcements' ? 'active' : '' ?>">
                    <i class="bi bi-megaphone"></i>
                    <span>Pengumuman</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/gallery" class="sidebar-menu-link <?= ($currentPage ?? '') === 'gallery' ? 'active' : '' ?>">
                    <i class="bi bi-images"></i>
                    <span>Galeri</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/users" class="sidebar-menu-link <?= ($currentPage ?? '') === 'users' ? 'active' : '' ?>">
                    <i class="bi bi-person-gear"></i>
                    <span>Pengguna</span>
                </a>
            </li>
        </ul>
        <?php endif; ?>
        
        <?php if (!isAdmin()): ?>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section-title">Menu Anggota</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard" class="sidebar-menu-link <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/user/status.php" class="sidebar-menu-link <?= ($currentPage ?? '') === 'status_oprec' ? 'active' : '' ?>">
                    <i class="bi bi-card-checklist"></i>
                    <span>Status Oprec</span>
                </a>
            </li>
        </ul>
        <?php endif; ?>
        
        <div class="sidebar-divider"></div>
        <div class="sidebar-section-title">Akun</div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/dashboard/profile.php" class="sidebar-menu-link <?= ($currentPage ?? '') === 'profile' ? 'active' : '' ?>">
                    <i class="bi bi-person"></i>
                    <span>Profil Saya</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>" class="sidebar-menu-link">
                    <i class="bi bi-globe"></i>
                    <span>Lihat Website</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= BASE_URL ?>/auth/logout.php" class="sidebar-menu-link text-danger">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </aside>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Header -->
        <header class="top-header">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb breadcrumb-custom mb-0">
                        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a></li>
                        <?php if (isset($breadcrumb)): ?>
                            <?php foreach ($breadcrumb as $item): ?>
                                <?php if (isset($item['url'])): ?>
                                    <li class="breadcrumb-item"><a href="<?= $item['url'] ?>"><?= $item['title'] ?></a></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item active"><?= $item['title'] ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ol>
                </nav>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-light position-relative" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        <?php if ($unreadMessagesCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                            <?= $unreadMessagesCount ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-3" style="width: 320px;">
                        <h6 class="mb-3">Pesan Baru (<?= $unreadMessagesCount ?>)</h6>
                        <div class="list-group list-group-flush">
                            <?php if (empty($recentUnreadMessages)): ?>
                                <p class="text-center text-muted small py-2 mb-0">Tidak ada pesan baru.</p>
                            <?php else: ?>
                                <?php foreach ($recentUnreadMessages as $m): ?>
                                    <a href="<?= BASE_URL ?>/dashboard/messages/view.php?id=<?= $m['id'] ?>" class="list-group-item list-group-item-action px-0 border-0">
                                        <div class="d-flex gap-2">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 flex-shrink-0" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-chat-text text-primary"></i>
                                            </div>
                                            <div class="overflow-hidden">
                                                <p class="mb-0 small fw-bold text-truncate"><?= htmlspecialchars($m['name']) ?></p>
                                                <p class="mb-0 small text-muted text-truncate"><?= htmlspecialchars($m['subject'] ?: substr($m['message'], 0, 30)) ?></p>
                                                <small class="text-muted" style="font-size: 0.7rem;"><?= timeAgo($m['created_at']) ?></small>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                                <hr class="dropdown-divider">
                                <a href="<?= BASE_URL ?>/dashboard/messages" class="dropdown-item text-center small py-2">Lihat Semua Pesan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="dropdown">
                    <button class="btn d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <?php if ($user['avatar']): ?>
                            <img src="<?= ASSETS_URL ?>/uploads/avatars/<?= $user['avatar'] ?>" class="avatar" alt="Avatar">
                        <?php else: ?>
                            <div class="avatar avatar-placeholder"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
                        <?php endif; ?>
                        <div class="text-start d-none d-md-block">
                            <div class="fw-semibold small"><?= htmlspecialchars($user['name']) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= ucfirst($user['role']) ?></div>
                        </div>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= BASE_URL ?>/dashboard/profile.php"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>
        
        <!-- Content -->
        <div class="content-wrapper">
            <?php displayFlash(); ?>
