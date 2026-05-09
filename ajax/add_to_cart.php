<?php
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Please login first']);
    exit();
}

$item_id = $_POST['item_id'] ?? 0;
$quantity = $_POST['quantity'] ?? 1;

if ($item_id && addToCart($_SESSION['user_id'], $item_id, $quantity)) {
    $cart_count = getCartItems($_SESSION['user_id'])->num_rows;
    echo json_encode(['success' => true, 'cart_count' => $cart_count]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to add to cart']);
}
?>