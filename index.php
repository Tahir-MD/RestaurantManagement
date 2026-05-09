<?php
require_once 'includes/functions.php';

// Get featured menu items
$db = db();
$featured_items = $db->query("SELECT * FROM menu_items WHERE is_popular = 1 LIMIT 6");
$categories = $db->query("SELECT * FROM categories WHERE status = 1");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Fine Dining Experience</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            overflow-x: hidden;
        }
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            background: url('assets/images/restaurant-bg.jpg') center/cover no-repeat fixed;
            position: relative;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.7), rgba(0,0,0,0.5));
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero-section h1 {
            font-size: 4rem;
            font-weight: bold;
            animation: fadeInUp 1s ease;
        }
        .hero-section p {
            font-size: 1.3rem;
            margin: 20px 0;
            animation: fadeInUp 1s ease 0.3s both;
        }
        .hero-section .btn {
            animation: fadeInUp 1s ease 0.6s both;
            margin: 10px;
            padding: 12px 30px;
            font-size: 1.1rem;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .feature-card i {
            font-size: 3rem;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        .menu-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .menu-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
        }
        .menu-card .price {
            color: #e74c3c;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .navbar {
            background: rgba(44, 62, 80, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            transition: all 0.3s;
        }
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: #e74c3c !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
        }
        .btn-outline-light:hover {
            background: white;
            color: #e74c3c !important;
        }
        footer {
            background: #2c3e50;
            color: white;
            padding: 50px 0 20px;
        }
        .social-links a {
            color: white;
            font-size: 1.5rem;
            margin: 0 10px;
            transition: all 0.3s;
        }
        .social-links a:hover {
            color: #e74c3c;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-dark navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-utensils"></i> <?php echo SITE_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                <?php if(isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-3" href="<?php echo isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-2" href="auth/logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-3" href="auth/login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary ms-2" href="auth/signup.php">
                            <i class="fas fa-user-plus"></i> Sign Up
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero-section">
    <div class="container hero-content">
        <h1>Welcome to <?php echo SITE_NAME; ?></h1>
        <p>Experience the finest dining with authentic flavors from around the world</p>
        <div>
            <a href="auth/signup.php" class="btn btn-primary btn-lg">
                <i class="fas fa-calendar-check"></i> Reserve a Table
            </a>
            <a href="#menu" class="btn btn-outline-light btn-lg">
                <i class="fas fa-utensils"></i> Explore Menu
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: bold;">
            Why Choose Us?
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fas fa-utensils"></i>
                    <h4>Exquisite Cuisine</h4>
                    <p>Prepared by master chefs using the freshest ingredients</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fas fa-tachometer-alt"></i>
                    <h4>Fast Service</h4>
                    <p>Quick order processing and prompt delivery</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fas fa-wifi"></i>
                    <h4>Free WiFi</h4>
                    <p>Stay connected while you enjoy your meal</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fas fa-clock"></i>
                    <h4>Open Late</h4>
                    <p>Serving until midnight on weekends</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fas fa-tag"></i>
                    <h4>Best Prices</h4>
                    <p>Affordable luxury dining experience</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="fas fa-heart"></i>
                    <h4>Loved by Many</h4>
                    <p>Thousands of happy customers</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section id="menu" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: bold;">
            Our Popular Dishes
        </h2>
        <div class="row g-4">
            <?php while($item = $featured_items->fetch_assoc()): ?>
            <div class="col-md-4 col-lg-4">
                <div class="menu-card">
                    <img src="assets/images/<?php echo $item['image'] ?? 'placeholder.jpg'; ?>" 
                         onerror="this.src='https://via.placeholder.com/300x200?text=<?php echo urlencode($item['name']); ?>'"
                         alt="<?php echo $item['name']; ?>">
                    <div class="p-4">
                        <h4><?php echo $item['name']; ?></h4>
                        <p class="text-muted"><?php echo substr($item['description'], 0, 80); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="price"><?php echo formatPrice($item['price']); ?></span>
                            <?php if(isLoggedIn()): ?>
                                <button class="btn btn-primary btn-sm add-to-cart" data-id="<?php echo $item['id']; ?>">
                                    <i class="fas fa-cart-plus"></i> Order
                                </button>
                            <?php else: ?>
                                <a href="auth/login.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-sign-in-alt"></i> Login to Order
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="auth/login.php" class="btn btn-primary btn-lg">
                <i class="fas fa-eye"></i> View Full Menu
            </a>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <h2 style="font-size: 2rem; font-weight: bold;">Visit Us</h2>
                <p class="lead">Welcome to TMD Restaurant - Best Dining in Thul City</p>
                <div class="mt-4">
                    <p><i class="fas fa-map-marker-alt text-danger"></i> <strong>Address:</strong> Joungal Mor Thul city , district Jacobabad, Sindh Pakistan</p>
                    <p><i class="fab fa-whatsapp text-success"></i> <strong>WhatsApp:</strong> 03054773174</p>
                    <p><i class="fas fa-envelope text-info"></i> <strong>Email:</strong> tahirdool67@gmail.com</p>
                    <p><i class="fas fa-clock text-warning"></i> <strong>Hours:</strong> Mon-Sun: 11:00 AM - 11:00 PM</p>
                </div>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-yelp"></i></a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 bg-white rounded-3 shadow">
                    <h4>Send us a message</h4>
                    <form action="contact.php" method="POST">
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="4" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-utensils"></i> <?php echo SITE_NAME; ?></h5>
                <p>Serving delicious food with love since 2020. We bring you the finest culinary experience.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="#home" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="#menu" class="text-white text-decoration-none">Menu</a></li>
                    <li><a href="#features" class="text-white text-decoration-none">Features</a></li>
                    <li><a href="#contact" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Opening Hours</h5>
                <p>Monday - Friday: 11:00 - 22:00<br>
                Saturday - Sunday: 10:00 - 23:00<br>
                Holidays: 12:00 - 20:00</p>
            </div>
        </div>
        <hr class="bg-light">
        <div class="text-center">
            <p>&copy; 2026 TMD Restaurant. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
    
    // Add to cart AJAX
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.id;
            fetch('ajax/add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'item_id=' + itemId
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Item added to cart!');
                }
            });
        });
    });
</script>
</body>
</html>