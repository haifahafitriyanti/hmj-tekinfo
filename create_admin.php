<?php
require_once __DIR__ . '/config/config.php';

$userModel = new User();
$email = 'admin@hmj.com';
$password = 'admin123';

// Check if admin exists
if ($userModel->emailExists($email)) {
    echo "Admin account ($email) already exists.<br>";
    echo "Password might be: admin123 (if not changed).<br>";
    echo "If you cannot login, delete this user from database or use a different email.";
} else {
    $userId = $userModel->create([
        'name' => 'Administrator',
        'email' => $email,
        'password' => $password,
        'phone' => '081234567890',
        'role' => 'admin'
    ]);
    
    if ($userId) {
        echo "Admin account created successfully!<br>";
        echo "Email: $email<br>";
        echo "Password: $password<br>";
    } else {
        echo "Failed to create admin account.";
    }
}
?>
