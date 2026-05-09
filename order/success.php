<?php
require_once '../includes/functions.php';
requireLogin();

$order_id = $_GET['order_id'] ?? 0;
$db = db();

$order = $db->prepare("
    SELECT o.*, u.full_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND o.user_id = ?
");
$order->bind_param("ii", $order_id, $_SESSION['user_id']);
$order->execute();
$order_data = $order->get_result()->fetch_assoc();

if (!$order_data) {
    redirect('../user/dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .success-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            max-width: 500px;
            animation: fadeInUp 0.6s ease;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .checkmark {
            width: 100px;
            height: 100px;
            background: #27ae60;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .checkmark i {
            font-size: 3rem;
            color: white;
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="checkmark">
            <i class="fas fa-check"></i>
        </div>
        <h2>Order Placed Successfully!</h2>
        <p class="text-muted">Thank you for your order</p>
        
        <div class="alert alert-info">
            <strong>Order #<?php echo $order_data['order_number'] ?? $order_data['id']; ?></strong><br>
            Total: $<?php echo number_format($order_data['total_amount'], 2); ?>
        </div>
        
        <p>You will receive a confirmation email shortly.</p>
        
        <div class="mt-4">
            <a href="../user/dashboard.php" class="btn btn-primary">
                <i class="fas fa-utensils"></i> Continue Shopping
            </a>
            <a href="../user/my_orders.php" class="btn btn-outline-secondary">
                <i class="fas fa-history"></i> View Orders
            </a>
        </div>
    </div>
</body>
</html>