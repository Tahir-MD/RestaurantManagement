<?php
require_once '../includes/functions.php';
requireAdmin();

$db = db();

// Get date filters
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Sales report
$sales_report = $db->prepare("
    SELECT 
        DATE(created_at) as date,
        COUNT(*) as order_count,
        SUM(total_amount) as total_sales,
        AVG(total_amount) as avg_order_value
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ? AND payment_status = 'paid'
    GROUP BY DATE(created_at)
    ORDER BY date DESC
");
$sales_report->bind_param("ss", $start_date, $end_date);
$sales_report->execute();
$sales_data = $sales_report->get_result();

// Top selling items
$top_items = $db->query("
    SELECT m.name, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
    FROM order_items oi
    JOIN menu_items m ON oi.menu_item_id = m.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'paid'
    GROUP BY m.id
    ORDER BY total_sold DESC
    LIMIT 10
");

// Category performance
$category_perf = $db->query("
    SELECT c.name, COUNT(oi.id) as items_sold, SUM(oi.subtotal) as revenue
    FROM order_items oi
    JOIN menu_items m ON oi.menu_item_id = m.id
    JOIN categories c ON m.category_id = c.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.payment_status = 'paid'
    GROUP BY c.id
    ORDER BY revenue DESC
");

// Order status summary
$status_summary = $db->query("
    SELECT status, COUNT(*) as count, SUM(total_amount) as total
    FROM orders
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY status
");

// Totals
$totals = $db->query("
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_revenue,
        AVG(total_amount) as avg_order,
        COUNT(DISTINCT user_id) as unique_customers
    FROM orders
    WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date' AND payment_status = 'paid'
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }
        .navbar {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
        }
        .sidebar {
            background: white;
            min-height: calc(100vh - 70px);
        }
        .sidebar .nav-link {
            color: #2c3e50;
            padding: 12px 20px;
            border-radius: 10px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        .stat-box {
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
        }
        .stat-box h3 {
            font-size: 2rem;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-utensils"></i> TMD Restaurant Admin
        </a>
        <div class="d-flex text-white">
            <span><?php echo $_SESSION['full_name']; ?></span>
            <a href="../auth/logout.php" class="btn btn-sm btn-outline-light ms-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <div class="sidebar p-3">
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
                    <a class="nav-link" href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
                    <a class="nav-link" href="manage_menu.php"><i class="fas fa-utensils"></i> Manage Menu</a>
                    <a class="nav-link active" href="reports.php"><i class="fas fa-file-alt"></i> Reports</a>
                </nav>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <h2 class="mb-4"><i class="fas fa-file-alt"></i> Sales Reports</h2>
            
            <!-- Date Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                        </div>
                        <div class="col-md-4">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Summary Stats -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="stat-box">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                        <h3><?php echo $totals['total_orders'] ?? 0; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-box">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                        <h3>$<?php echo number_format($totals['total_revenue'] ?? 0, 2); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-box">
                        <i class="fas fa-chart-line fa-2x"></i>
                        <h3>$<?php echo number_format($totals['avg_order'] ?? 0, 2); ?></h3>
                        <p>Avg Order Value</p>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-box">
                        <i class="fas fa-users fa-2x"></i>
                        <h3><?php echo $totals['unique_customers'] ?? 0; ?></h3>
                        <p>Unique Customers</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Daily Sales Table -->
                <div class="col-md-8 mb-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-calendar-day"></i> Daily Sales</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Orders</th>
                                            <th>Total Sales</th>
                                            <th>Avg Order</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $sales_data->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                                            <td><?php echo $row['order_count']; ?></td>
                                            <td class="text-success">$<?php echo number_format($row['total_sales'], 2); ?></td>
                                            <td>$<?php echo number_format($row['avg_order_value'], 2); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Status Summary -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Order Status</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart" height="250"></canvas>
                            <hr>
                            <?php while($status = $status_summary->fetch_assoc()): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo ucfirst($status['status']); ?></span>
                                <span><strong><?php echo $status['count']; ?></strong> orders</span>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Top Selling Items -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-fire"></i> Top Selling Items</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr><th>Item</th><th>Sold</th><th>Revenue</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php while($item = $top_items->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $item['name']; ?></td>
                                            <td><?php echo $item['total_sold']; ?> units</td>
                                            <td class="text-success">$<?php echo number_format($item['revenue'], 2); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Category Performance -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Category Performance</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr><th>Category</th><th>Items Sold</th><th>Revenue</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php while($cat = $category_perf->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $cat['name']; ?></td>
                                            <td><?php echo $cat['items_sold']; ?></td>
                                            <td class="text-success">$<?php echo number_format($cat['revenue'], 2); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusData = <?php 
        $statuses = [];
        $counts = [];
        $status_summary = $db->query("SELECT status, COUNT(*) as count FROM orders WHERE DATE(created_at) BETWEEN '$start_date' AND '$end_date' GROUP BY status");
        while($row = $status_summary->fetch_assoc()) {
            $statuses[] = ucfirst($row['status']);
            $counts[] = $row['count'];
        }
        echo json_encode(['labels' => $statuses, 'data' => $counts]);
    ?>;
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusData.labels,
            datasets: [{
                data: statusData.data,
                backgroundColor: ['#e74c3c', '#f39c12', '#3498db', '#2ecc71', '#95a5a6']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });
</script>
</body>
</html>