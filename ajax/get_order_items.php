<?php
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    exit();
}

$order_id = $_GET['order_id'] ?? 0;
$db = db();

$items = $db->prepare("
    SELECT oi.*, m.name 
    FROM order_items oi 
    JOIN menu_items m ON oi.menu_item_id = m.id 
    WHERE oi.order_id = ?
");
$items->bind_param("i", $order_id);
$items->execute();
$result = $items->get_result();
?>

<div class="table-responsive">
    <table class="table table-sm">
        <thead>
            <tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
            <?php while($item = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>$<?php echo number_format($item['price'], 2); ?></td>
                <td>$<?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>