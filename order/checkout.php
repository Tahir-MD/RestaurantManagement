<?php
require_once '../includes/functions.php';
requireLogin();

$db = db();
$user_id = $_SESSION['user_id'];

// Get cart items
$cart_items = getCartItems($user_id);
$cart_total = getCartTotal($user_id);

if ($cart_items->num_rows == 0) {
    redirect('../user/dashboard.php');
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $table_number = $_POST['table_number'] ?? null;
    $order_type = $_POST['order_type'];
    $payment_method = $_POST['payment_method'];
    $special_instructions = sanitizeInput($_POST['special_instructions'] ?? '');
    
    // Generate order number
    $order_number = 'ORD' . date('Ymd') . rand(1000, 9999);
    
    // Start transaction
    $db->begin_transaction();
    
    try {
        // Insert order
        $stmt = $db->prepare("
            INSERT INTO orders (order_number, user_id, table_number, total_amount, order_type, payment_method, special_instructions, status, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')
        ");
        $stmt->bind_param("siidsss", $order_number, $user_id, $table_number, $cart_total, $order_type, $payment_method, $special_instructions);
        $stmt->execute();
        $order_id = $db->insert_id;
        
        // Insert order items
        $cart_items_data = getCartItems($user_id);
        while ($item = $cart_items_data->fetch_assoc()) {
            $stmt = $db->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $item['menu_item_id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }
        
        // Clear cart
        $db->query("DELETE FROM cart WHERE user_id = $user_id");
        
        $db->commit();
        
        logActivity($user_id, 'Place Order', "Order placed: $order_number");
        
        // Redirect to success page
        header("Location: success.php?order_id=$order_id");
        exit();
        
    } catch (Exception $e) {
        $db->rollback();
        $error = "Order failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }
        .navbar {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container px-4">
        <a class="navbar-brand" href="../user/dashboard.php">
            <i class="fas fa-utensils"></i> TMD Restaurant
        </a>
        <div class="text-white">
            <span><?php echo $_SESSION['full_name']; ?></span>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-4"><i class="fas fa-credit-card"></i> Checkout</h4>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Order Type</label>
                            <select name="order_type" class="form-control" required onchange="toggleTableNumber(this.value)">
                                <option value="dine_in">Dine In</option>
                                <option value="takeaway">Takeaway</option>
                                <option value="delivery">Delivery</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="tableNumberDiv">
                            <label class="form-label">Table Number</label>
                            <select name="table_number" class="form-control">
                                <option value="">Select Table</option>
                                <?php for($i = 1; $i <= 20; $i++): ?>
                                <option value="<?php echo $i; ?>">Table <?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="cash">Cash</option>
                                <option value="card">Credit/Debit Card</option>
                                <option value="online">Online Payment</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Special Instructions</label>
                            <textarea name="special_instructions" class="form-control" rows="3" placeholder="Any special requests?"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-check-circle"></i> Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h5><i class="fas fa-shopping-cart"></i> Order Summary</h5>
                    <hr>
                    <?php 
                    $cart_items_data = getCartItems($user_id);
                    while($item = $cart_items_data->fetch_assoc()): 
                    ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo $item['name']; ?> x <?php echo $item['quantity']; ?></span>
                        <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                    </div>
                    <?php endwhile; ?>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-success">$<?php echo number_format($cart_total, 2); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleTableNumber(orderType) {
    const tableDiv = document.getElementById('tableNumberDiv');
    if (orderType === 'dine_in') {
        tableDiv.style.display = 'block';
    } else {
        tableDiv.style.display = 'none';
    }
}
</script>
</body>
</html>