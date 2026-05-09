<?php
require_once '../includes/functions.php';

$user_id = $_SESSION['user_id'] ?? 0;
logActivity($user_id, 'Logout', 'User logged out');

session_destroy();
setcookie('remember_token', '', time() - 3600, '/');

redirect('../index.php');
?>