<?php
require_once __DIR__ . '/config/config.php';
$memberModel = new Member();
$members = $memberModel->getAll();
echo json_encode($members, JSON_PRETTY_PRINT);
?>
