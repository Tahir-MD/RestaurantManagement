<?php
require_once '../includes/functions.php';
requireLogin();

if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

$db = db();
$user_id = $_SESSION['user_id'];

// Get user orders
$orders = $db->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$orders->bind_param("i", $user_id);
$orders->execute();
$user_orders = $orders->get_result();

// Get cart items
$cart_items = getCartItems($user_id);
$cart_total = getCartTotal($user_id);

// Get menu items
$menu_items = $db->query("
    SELECT m.*, c.name as category_name 
    FROM menu_items m 
    JOIN categories c ON m.category_id = c.id 
    WHERE m.is_available = 1 
    ORDER BY m.is_popular DESC, m.name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - <?php echo SITE_NAME; ?></title>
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
        .navbar-brand {
            color: #e74c3c !important;
            font-weight: bold;
        }
        .menu-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            cursor: pointer;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .menu-card:hover {
            transform: translateY(-5px);
        }
        .menu-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #f0f0f0;
        }
        .price {
            color: #e74c3c;
            font-size: 1.3rem;
            font-weight: bold;
        }
        .cart-sidebar {
            position: fixed;
            right: 0;
            top: 70px;
            width: 350px;
            background: white;
            height: calc(100vh - 70px);
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
            padding: 20px;
            overflow-y: auto;
            transform: translateX(100%);
            transition: transform 0.3s;
            z-index: 1000;
        }
        .cart-sidebar.show {
            transform: translateX(0);
        }
        .cart-toggle {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1001;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="#">
            <i class="fas fa-utensils"></i> TMD Restaurant
        </a>
        <div class="d-flex text-white">
            <i class="fas fa-user-circle me-2"></i>
            <span>Welcome, <?php echo $_SESSION['full_name']; ?></span>
            <a href="../auth/logout.php" class="btn btn-sm btn-outline-light ms-3">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 p-4">
            <h2 class="mb-4">🍽️ Our Menu</h2>
            
            <div class="row g-4">
                <?php while($item = $menu_items->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="menu-card">
                        <img src="../assets/images/<?php echo $item['image'] ?? 'placeholder.jpg'; ?>" 
                             onerror="this.src='https://via.placeholder.com/300x180?text=<?php echo urlencode($item['name']); ?>'"
                             alt="<?php echo $item['name']; ?>">
                        <div class="p-3">
                            <div class="d-flex justify-content-between">
                                <h5><?php echo $item['name']; ?></h5>
                                <?php if($item['is_popular']): ?>
                                    <span class="badge bg-warning text-dark"><i class="fas fa-fire"></i> Popular</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small"><?php echo $item['category_name']; ?></p>
                            <p class="small"><?php echo substr($item['description'], 0, 80); ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price"><?php echo formatPrice($item['price']); ?></span>
                                <button class="btn btn-primary btn-sm add-to-cart" data-id="<?php echo $item['id']; ?>">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        
        <div class="col-md-4 p-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-history"></i> My Recent Orders</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php if($user_orders->num_rows > 0): ?>
                            <?php while($order = $user_orders->fetch_assoc()): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>#<?php echo $order['order_number'] ?? $order['id']; ?></strong>
                                        <br>
                                        <small><?php echo formatDate($order['created_at']); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                            <?php echo $order['payment_status']; ?>
                                        </span>
                                        <br>
                                        <strong>$<?php echo number_format($order['total_amount'], 2); ?></strong>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <?php echo getStatusBadge($order['status']); ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="list-group-item text-center text-muted">
                                No orders yet
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cart Sidebar -->
<div class="cart-sidebar" id="cartSidebar">
    <h5><i class="fas fa-shopping-cart"></i> Your Cart</h5>
    <hr>
    <div id="cartItems">
        <?php if($cart_items->num_rows > 0): ?>
            <?php while($item = $cart_items->fetch_assoc()): ?>
            <div class="cart-item mb-3">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong><?php echo $item['name']; ?></strong>
                        <br>
                        <small>$<?php echo number_format($item['price'], 2); ?> x <?php echo $item['quantity']; ?></small>
                    </div>
                    <div class="text-end">
                        <strong>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                        <br>
                        <button class="btn btn-sm btn-danger remove-from-cart" data-id="<?php echo $item['id']; ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
            <hr>
            <div class="d-flex justify-content-between">
                <strong>Total:</strong>
                <strong>$<?php echo number_format($cart_total, 2); ?></strong>
            </div>
            <button class="btn btn-primary w-100 mt-3 checkout-btn">
                <i class="fas fa-credit-card"></i> Checkout
            </button>
        <?php else: ?>
            <p class="text-center text-muted">Your cart is empty</p>
        <?php endif; ?>
    </div>
</div>

<button class="cart-toggle" id="cartToggle">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-badge" id="cartCount"><?php echo $cart_items->num_rows; ?></span>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Cart toggle
    $('#cartToggle').click(function() {
        $('#cartSidebar').toggleClass('show');
    });
    
    // Add to cart
    $('.add-to-cart').click(function() {
        const itemId = $(this).data('id');
        $.post('../ajax/add_to_cart.php', {item_id: itemId}, function(response) {
            if(response.success) {
                location.reload();
            }
        }, 'json');
    });
    
    // Remove from cart
    $('.remove-from-cart').click(function() {
        const cartId = $(this).data('id');
        $.post('../ajax/remove_from_cart.php', {cart_id: cartId}, function(response) {
            if(response.success) {
                location.reload();
            }
        }, 'json');
    });
    
    // Checkout
    $('.checkout-btn').click(function() {
        window.location.href = '../order/checkout.php';
    });
</script>
</body>
</html>