<?php
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false]);
    exit();
}

$cart_id = $_POST['cart_id'] ?? 0;
$db = db();

$stmt = $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>