<?php
require_once __DIR__ . '/../config/config.php';

if (isLoggedIn()) {
    Auth::logActivity('logout', 'User logged out');
    
    session_unset();
    session_destroy();
}

setFlash('success', 'Anda telah berhasil logout');
redirect('/auth/login.php');
