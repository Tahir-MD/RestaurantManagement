<?php
// =============================================
// Helper Functions
// =============================================

require_once __DIR__ . '/db_connection.php';

// ========== AUTHENTICATION FUNCTIONS ==========

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

function isStaff() {
    return isset($_SESSION['user_role']) && ($_SESSION['user_role'] == 'admin' || $_SESSION['user_role'] == 'staff');
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('auth/login.php');
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirect('user/dashboard.php');
    }
}

// ========== REDIRECTION ==========

function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

function back() {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

// ========== MESSAGES ==========

function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                    {$message}
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    return '';
}

// ========== SECURITY ==========

function generateToken() {
    return bin2hex(random_bytes(32));
}

function validateToken($token, $stored_token) {
    return hash_equals($stored_token, $token);
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// ========== PASSWORD RESET ==========

function sendPasswordResetEmail($email, $token) {
    $resetLink = SITE_URL . "auth/reset_password.php?token=" . $token;
    $subject = "Password Reset Request - " . SITE_NAME;
    $message = "
    <html>
    <head>
        <title>Password Reset</title>
    </head>
    <body>
        <h2>Hello!</h2>
        <p>You requested to reset your password. Click the link below:</p>
        <p><a href='{$resetLink}' style='background:#e74c3c; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Reset Password</a></p>
        <p>Or copy this link: {$resetLink}</p>
        <p>This link expires in 1 hour.</p>
        <p>If you didn't request this, ignore this email.</p>
        <br>
        <p>Regards,<br>" . SITE_NAME . "</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_EMAIL . "\r\n";
    
    return mail($email, $subject, $message, $headers);
}

// ========== ACTIVITY LOGGING ==========

function logActivity($user_id, $action, $details = '') {
    $db = db();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $action, $details, $ip);
    return $stmt->execute();
}

// ========== FILE UPLOAD ==========

function uploadFile($file, $targetDir = '../assets/uploads/') {
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = time() . '_' . basename($file['name']);
    $targetFile = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    
    if (!in_array($fileType, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File too large'];
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return ['success' => true, 'filename' => $fileName];
    }
    
    return ['success' => false, 'error' => 'Upload failed'];
}

// ========== FORMATTING ==========

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

function formatDate($date) {
    return date('M d, Y h:i A', strtotime($date));
}

function getStatusBadge($status) {
    $badges = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'preparing' => 'primary',
        'ready' => 'secondary',
        'completed' => 'success',
        'cancelled' => 'danger',
        'paid' => 'success',
        'unpaid' => 'danger'
    ];
    $color = $badges[$status] ?? 'secondary';
    return "<span class='badge bg-{$color}'>{$status}</span>";
}

// ========== DASHBOARD STATS ==========

function getDashboardStats() {
    $db = db();
    $stats = [];
    
    // Total users
    $result = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
    $stats['total_users'] = $result->fetch_assoc()['count'];
    
    // Total orders today
    $result = $db->query("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = CURDATE()");
    $stats['today_orders'] = $result->fetch_assoc()['count'];
    
    // Today's revenue
    $result = $db->query("SELECT SUM(total_amount) as total FROM orders WHERE DATE(created_at) = CURDATE() AND payment_status = 'paid'");
    $stats['today_revenue'] = $result->fetch_assoc()['total'] ?? 0;
    
    // Total menu items
    $result = $db->query("SELECT COUNT(*) as count FROM menu_items");
    $stats['total_menu'] = $result->fetch_assoc()['count'];
    
    // Pending orders
    $result = $db->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
    $stats['pending_orders'] = $result->fetch_assoc()['count'];
    
    return $stats;
}

// ========== CART FUNCTIONS ==========

function addToCart($user_id, $item_id, $quantity = 1) {
    $db = db();
    $check = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND menu_item_id = ?");
    $check->bind_param("ii", $user_id, $item_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $cart = $result->fetch_assoc();
        $new_qty = $cart['quantity'] + $quantity;
        $update = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $cart['id']);
        return $update->execute();
    } else {
        $insert = $db->prepare("INSERT INTO cart (user_id, menu_item_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $item_id, $quantity);
        return $insert->execute();
    }
}

function getCartItems($user_id) {
    $db = db();
    $stmt = $db->prepare("
        SELECT c.*, m.name, m.price, m.image 
        FROM cart c 
        JOIN menu_items m ON c.menu_item_id = m.id 
        WHERE c.user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

function getCartTotal($user_id) {
    $db = db();
    $stmt = $db->prepare("
        SELECT SUM(c.quantity * m.price) as total 
        FROM cart c 
        JOIN menu_items m ON c.menu_item_id = m.id 
        WHERE c.user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}
?>