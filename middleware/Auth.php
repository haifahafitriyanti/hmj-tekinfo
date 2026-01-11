<?php
/**
 * Authentication Middleware
 * HMJTKINFO - Himpunan Mahasiswa Jurusan Teknik Informatika
 */

class Auth {
    /**
     * Check if user is authenticated
     * Redirects to login if not
     */
    public static function requireLogin() {
        if (!isLoggedIn()) {
            setFlash('warning', 'Silakan login terlebih dahulu');
            redirect('/auth/login.php');
        }
    }

    /**
     * Check if user is admin
     * Redirects to dashboard if not admin
     */
    public static function requireAdmin() {
        self::requireLogin();
        
        if (!isAdmin()) {
            setFlash('danger', 'Anda tidak memiliki akses ke halaman ini');
            redirect('/dashboard/index.php');
        }
    }

    /**
     * Check if user is guest (not logged in)
     * Redirects to dashboard if already logged in
     */
    public static function requireGuest() {
        if (isLoggedIn()) {
            redirect('/dashboard/index.php');
        }
    }

    /**
     * Verify CSRF token on POST requests
     */
    public static function verifyCSRF() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!verifyCSRFToken($token)) {
                setFlash('danger', 'Invalid request. Please try again.');
                redirect($_SERVER['HTTP_REFERER'] ?? '/');
            }
        }
    }

    /**
     * Log user activity
     */
    public static function logActivity($action, $description = '') {
        if (!isLoggedIn()) return;
        
        $db = Database::getInstance();
        $userId = $_SESSION['user_id'];
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $userId, $action, $description, $ipAddress, $userAgent);
        $stmt->execute();
    }
}
