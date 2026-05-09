<?php
// =============================================
// Configuration File
// =============================================

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'restaurant_management');

// Site configuration
define('SITE_NAME', 'TMD Restaurant');
define('SITE_URL', 'http://localhost/restaurant_management/');
define('SITE_EMAIL', 'tahirdool67@gmail.com');
define('ADMIN_EMAIL', 'admin@restaurant.com');

// Timezone
date_default_timezone_set('Asia/Karachi');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Upload settings
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Order statuses
define('ORDER_STATUSES', [
    'pending' => 'Pending',
    'confirmed' => 'Confirmed',
    'preparing' => 'Preparing',
    'ready' => 'Ready for Pickup',
    'completed' => 'Completed',
    'cancelled' => 'Cancelled'
]);

// Payment statuses
define('PAYMENT_STATUSES', [
    'pending' => 'Pending',
    'paid' => 'Paid',
    'failed' => 'Failed',
    'refunded' => 'Refunded'
]);

// Table numbers (for dine-in)
define('TABLE_NUMBERS', range(1, 20));