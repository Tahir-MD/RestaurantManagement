<?php
require_once '../includes/functions.php';
requireLogin();

if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

$db = db();
$user_id = $_SESSION['user_id'];

// Pagination
$page = $_GET['page'] ?? 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total orders count
$count_result = $db->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
$count_result->bind_param("i", $user_id);
$count_result->execute();
$total_orders = $count_result->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_orders / $limit);

// Get user orders with pagination
$orders = $db->prepare("
    SELECT o.*, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC 
    LIMIT ? OFFSET ?
");
$orders->bind_param("iii", $user_id, $limit, $offset);
$orders->execute();
$user_orders = $orders->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - <?php echo SITE_NAME; ?></title>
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
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .order-card {
            transition: transform 0.3s;
            cursor: pointer;
        }
        .order-card:hover {
            transform: translateY(-5px);
        }
        .order-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
            display: none;
        }
        .order-details.show {
            display: block;
        }
        .status-timeline {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            position: relative;
        }
        .status-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 1;
        }
        .status-step .circle {
            width: 40px;
            height: 40px;
            background: #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            position: relative;
            z-index: 2;
        }
        .status-step.completed .circle {
            background: #27ae60;
            color: white;
        }
        .status-step.active .circle {
            background: #e74c3c;
            color: white;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(231, 76, 60, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(231, 76, 60, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(231, 76, 60, 0); }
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
            <span><?php echo $_SESSION['full_name']; ?></span>
            <a href="dashboard.php" class="btn btn-sm btn-outline-light ms-3">
                <i class="fas fa-arrow-left"></i> Back to Menu
            </a>
            <a href="../auth/logout.php" class="btn btn-sm btn-outline-light ms-2">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-history"></i> My Order History</h2>
        <a href="dashboard.php" class="btn btn-primary">
            <i class="fas fa-utensils"></i> Continue Shopping
        </a>
    </div>
    
    <?php if($user_orders->num_rows > 0): ?>
        <div class="row">
            <?php while($order = $user_orders->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card order-card" onclick="toggleOrderDetails(<?php echo $order['id']; ?>)">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="mb-1">Order #<?php echo $order['order_number'] ?? $order['id']; ?></h5>
                                <small class="text-muted"><?php echo formatDate($order['created_at']); ?></small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-<?php echo $order['payment_status'] == 'paid' ? 'success' : 'warning'; ?> mb-2">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                                <br>
                                <strong class="text-success">$<?php echo number_format($order['total_amount'], 2); ?></strong>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <?php echo getStatusBadge($order['status']); ?>
                            <span class="ms-2"><i class="fas fa-box"></i> <?php echo $order['item_count']; ?> items</span>
                        </div>
                        
                        <div class="order-details" id="orderDetails-<?php echo $order['id']; ?>">
                            <hr>
                            <h6>Order Items:</h6>
                            <div class="order-items" data-order-id="<?php echo $order['id']; ?>">
                                <div class="text-center">
                                    <div class="spinner-border spinner-border-sm text-primary"></div> Loading...
                                </div>
                            </div>
                            
                            <div class="status-timeline">
                                <?php
                                $statuses = ['pending', 'confirmed', 'preparing', 'ready', 'completed'];
                                $current_status = $order['status'];
                                $current_index = array_search($current_status, $statuses);
                                ?>
                                <?php foreach($statuses as $index => $status): ?>
                                <div class="status-step <?php 
                                    echo $index <= $current_index ? 'completed' : '';
                                    echo $index == $current_index ? 'active' : '';
                                ?>">
                                    <div class="circle">
                                        <?php
                                        $icons = [
                                            'pending' => 'fa-clock',
                                            'confirmed' => 'fa-check-circle',
                                            'preparing' => 'fa-utensils',
                                            'ready' => 'fa-bell',
                                            'completed' => 'fa-flag-checkered'
                                        ];
                                        ?>
                                        <i class="fas <?php echo $icons[$status]; ?>"></i>
                                    </div>
                                    <small><?php echo ucfirst($status); ?></small>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if($order['status'] == 'completed'): ?>
                            <div class="text-center mt-3">
                                <a href="#" class="btn btn-sm btn-outline-success" onclick="event.stopPropagation(); writeReview(<?php echo $order['id']; ?>)">
                                    <i class="fas fa-star"></i> Write a Review
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <!-- Pagination -->
        <?php if($total_pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
        
    <?php else: ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #ddd;"></i>
                <h3 class="mt-3">No Orders Yet</h3>
                <p class="text-muted">You haven't placed any orders yet.</p>
                <a href="dashboard.php" class="btn btn-primary">
                    <i class="fas fa-utensils"></i> Start Ordering
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function toggleOrderDetails(orderId) {
    const detailsDiv = document.getElementById(`orderDetails-${orderId}`);
    if (detailsDiv.classList.contains('show')) {
        detailsDiv.classList.remove('show');
    } else {
        detailsDiv.classList.add('show');
        // Load order items if not loaded
        const itemsDiv = detailsDiv.querySelector('.order-items');
        if (itemsDiv && itemsDiv.innerHTML.includes('Loading')) {
            loadOrderItems(orderId);
        }
    }
}

function loadOrderItems(orderId) {
    $.get(`../ajax/get_order_items.php?order_id=${orderId}`, function(data) {
        $(`#orderDetails-${orderId} .order-items`).html(data);
    });
}

function writeReview(orderId) {
    // Implement review modal
    alert('Review feature coming soon!');
}
</script>
</body>
</html>