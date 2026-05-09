<?php
require_once '../includes/functions.php';
requireAdmin();

$db = db();
$message = '';

// Handle Add/Edit/Delete menu items
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_item'])) {
        $category_id = $_POST['category_id'];
        $name = sanitizeInput($_POST['name']);
        $description = sanitizeInput($_POST['description']);
        $price = $_POST['price'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        $is_popular = isset($_POST['is_popular']) ? 1 : 0;
        
        $stmt = $db->prepare("INSERT INTO menu_items (category_id, name, description, price, is_available, is_popular) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdii", $category_id, $name, $description, $price, $is_available, $is_popular);
        
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Menu item added successfully!</div>';
            logActivity($_SESSION['user_id'], 'Add Menu Item', "Added: $name");
        }
    } elseif (isset($_POST['update_item'])) {
        $item_id = $_POST['item_id'];
        $category_id = $_POST['category_id'];
        $name = sanitizeInput($_POST['name']);
        $description = sanitizeInput($_POST['description']);
        $price = $_POST['price'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        $is_popular = isset($_POST['is_popular']) ? 1 : 0;
        
        $stmt = $db->prepare("UPDATE menu_items SET category_id=?, name=?, description=?, price=?, is_available=?, is_popular=? WHERE id=?");
        $stmt->bind_param("issdiii", $category_id, $name, $description, $price, $is_available, $is_popular, $item_id);
        $stmt->execute();
        $message = '<div class="alert alert-success">Menu item updated!</div>';
    } elseif (isset($_POST['delete_item'])) {
        $item_id = $_POST['item_id'];
        $stmt = $db->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $message = '<div class="alert alert-success">Item deleted!</div>';
    }
}

// Fetch data
$menu_items = $db->query("SELECT m.*, c.name as category_name FROM menu_items m LEFT JOIN categories c ON m.category_id = c.id ORDER BY m.category_id, m.name");
$categories = $db->query("SELECT * FROM categories WHERE status = 1");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - Admin Panel</title>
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
        .price {
            color: #e74c3c;
            font-weight: bold;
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
                    <a class="nav-link active" href="manage_menu.php"><i class="fas fa-utensils"></i> Manage Menu</a>
                    <a class="nav-link" href="reports.php"><i class="fas fa-file-alt"></i> Reports</a>
                </nav>
            </div>
        </div>
        
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-utensils"></i> Menu Management</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="fas fa-plus"></i> Add Menu Item
                </button>
            </div>
            
            <?php echo $message; ?>
            
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Popular</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($item = $menu_items->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $item['id']; ?></td>
                                    <td><?php echo $item['category_name'] ?? 'Uncategorized'; ?></td>
                                    <td><strong><?php echo $item['name']; ?></strong></td>
                                    <td><?php echo substr($item['description'], 0, 50); ?>...</td>
                                    <td class="price">$<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $item['is_available'] ? 'success' : 'danger'; ?>">
                                            <?php echo $item['is_available'] ? 'Available' : 'Out of Stock'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($item['is_popular']): ?>
                                            <i class="fas fa-fire text-warning"></i> Popular
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info edit-item" 
                                                data-id="<?php echo $item['id']; ?>"
                                                data-category="<?php echo $item['category_id']; ?>"
                                                data-name="<?php echo $item['name']; ?>"
                                                data-description="<?php echo htmlspecialchars($item['description']); ?>"
                                                data-price="<?php echo $item['price']; ?>"
                                                data-available="<?php echo $item['is_available']; ?>"
                                                data-popular="<?php echo $item['is_popular']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete this item?')">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <button type="submit" name="delete_item" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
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

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Add Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <?php $cats = $categories; mysqli_data_seek($cats, 0); ?>
                            <?php while($cat = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Item Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Price ($)</label>
                        <input type="number" name="price" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_available" class="form-check-input" id="is_available" checked>
                        <label class="form-check-label" for="is_available">Available</label>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_popular" class="form-check-input" id="is_popular">
                        <label class="form-check-label" for="is_popular">Popular Item</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_item" class="btn btn-primary">Add Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                <div class="modal-body">
                    <input type="hidden" name="item_id" id="edit_item_id">
                    <div class="mb-3">
                        <label>Category</label>
                        <select name="category_id" id="edit_category" class="form-control" required>
                            <?php $cats = $categories; mysqli_data_seek($cats, 0); ?>
                            <?php while($cat = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Item Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Price ($)</label>
                        <input type="number" name="price" id="edit_price" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_available" class="form-check-input" id="edit_available">
                        <label class="form-check-label">Available</label>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_popular" class="form-check-input" id="edit_popular">
                        <label class="form-check-label">Popular Item</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_item" class="btn btn-primary">Update Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Edit item functionality
    document.querySelectorAll('.edit-item').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_item_id').value = this.dataset.id;
            document.getElementById('edit_category').value = this.dataset.category;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_description').value = this.dataset.description;
            document.getElementById('edit_price').value = this.dataset.price;
            document.getElementById('edit_available').checked = this.dataset.available == '1';
            document.getElementById('edit_popular').checked = this.dataset.popular == '1';
            
            new bootstrap.Modal(document.getElementById('editItemModal')).show();
        });
    });
</script>
</body>
</html>