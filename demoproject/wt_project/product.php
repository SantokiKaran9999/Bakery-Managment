<?php
include("connect.php");
session_start();

// Fetch cart count
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $cart_result = mysqli_query($conn, "SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = $user_id");
    if ($cart_result && mysqli_num_rows($cart_result) > 0) {
        $cart_data = mysqli_fetch_assoc($cart_result);
        $cart_count = $cart_data['total_items'] ?? 0;
    }
}

// Handle search query and selected category
$search_query = $_GET['search'] ?? '';
$selected_category = $_GET['category'] ?? '';

$conditions = [];
if (!empty($search_query)) {
    $sanitized_search_query = mysqli_real_escape_string($conn, $search_query);
    $conditions[] = "(product_name LIKE '%$sanitized_search_query%' OR product_description LIKE '%$sanitized_search_query%')";
}

if (!empty($selected_category) && $selected_category !== 'all') {
    $conditions[] = "category_id = " . intval($selected_category);
}

$query = "SELECT * FROM products";
if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Chocolate Bliss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #5C3A21;
            --secondary: #8B4513;
            --light: #F8F1E9;
            --dark: #2A1A0F;
            --accent: #D2B48C;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark);
            background-color: #FFF9F0;
            padding-top: 80px;
        }
        
        .navbar {
            background-color: var(--primary) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .navbar-brand img {
            height: 50px;
        }
        
        .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 8px 15px !important;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--accent) !important;
            transform: translateY(-2px);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1493925410384-84f842e616fb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        
        .hero-product-image {
            max-height: 300px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 5px solid var(--accent);
            transition: transform 0.3s;
        }
        
        .hero-product-image:hover {
            transform: scale(1.05);
        }
        
        .search-filter-container {
            max-width: 1200px;
            margin: 0 auto 40px;
            padding: 0 20px;
        }
        
        .search-filter-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .search-form {
            display: flex;
            background: white;
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .search-input {
            flex: 1;
            border: none;
            padding: 15px 25px;
            font-size: 16px;
        }
        
        .search-button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0 25px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .search-button:hover {
            background-color: var(--dark);
        }
        
        .filter-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .filter-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0;
        }
        
        .category-select {
            padding: 12px 20px;
            border-radius: 8px;
            border: 1px solid var(--accent);
            background-color: white;
            font-size: 16px;
            color: var(--dark);
            flex: 1;
            max-width: 300px;
        }
        
        .product-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            padding: 0 20px;
            max-width: 1200px;
            margin: 0 auto 50px;
        }
        
        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .product-image:hover {
            transform: scale(1.03);
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 15px;
        }
        
        .add-to-cart {
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .add-to-cart:hover {
            background-color: var(--dark);
        }
        
        .cart-float-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 100;
            transition: all 0.3s;
        }
        
        .cart-float-btn:hover {
            background-color: var(--dark);
            transform: scale(1.1);
            color: white;
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff4757;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        .empty-products {
            text-align: center;
            grid-column: 1 / -1;
            padding: 50px 0;
        }
        
        .empty-icon {
            font-size: 60px;
            color: var(--accent);
            margin-bottom: 20px;
        }
        
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: var(--primary);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
        }
        
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 0;
        }
        
        .footer-links h5 {
            color: var(--accent);
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s;
            display: block;
            margin-bottom: 10px;
        }
        
        .footer-links a:hover {
            color: var(--accent);
            padding-left: 5px;
        }
        
        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--accent);
            color: var(--dark);
            transform: translateY(-3px);
        }
        
        .copyright {
            background-color: rgba(0,0,0,0.2);
            padding: 20px 0;
            margin-top: 40px;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
                text-align: center;
                margin-bottom: 30px;
            }
            
            .hero-product-image {
                margin-top: 30px;
                max-height: 250px;
            }
            
            .search-filter-box {
                padding: 20px;
            }
            
            .filter-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .category-select {
                max-width: 100%;
                width: 100%;
            }
            
            .product-container {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
                padding: 0 15px;
            }
        }

        /* Floating Chocolate Animations */
        .chocolate-particle {
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: var(--primary);
            border-radius: 50%;
            opacity: 0.3;
            animation: float 6s ease-in-out infinite;
            z-index: 1;
        }

        .chocolate-flake {
            position: absolute;
            width: 30px;
            height: 30px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M50 0 Q60 30 50 60 Q40 90 50 100 Q60 90 50 60 Q40 30 50 0" fill="%235C3A21"/></svg>');
            background-size: contain;
            background-repeat: no-repeat;
            opacity: 0.5;
            animation: float 8s ease-in-out infinite, sway 10s ease-in-out infinite;
            z-index: 1;
        }

        /* Bouncing Chocolate Ball */
        .chocolate-ball {
            position: fixed;
            width: 60px;
            height: 60px;
            background: radial-gradient(circle at 30% 30%, var(--primary) 0%, var(--dark) 100%);
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            z-index: 999;
            animation: bounce 2s ease infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @keyframes sway {
            0%, 100% { transform: rotate(-5deg); }
            50% { transform: rotate(5deg); }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background-color: var(--light);
        }

        .modal-header {
            background-color: var(--primary);
            color: white;
            border-bottom: none;
        }

        .modal-body {
            padding: 30px;
        }

        #modalProductImage {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        #modalProductImage:hover {
            transform: scale(1.02);
        }

        #modalProductName {
            color: var(--primary);
            font-weight: 700;
            font-size: 28px;
        }

        #modalProductDescription {
            font-size: 16px;
            line-height: 1.6;
            color: var(--dark);
        }

        #modalProductPrice {
            color: var(--secondary);
            font-weight: 700;
            font-size: 24px;
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            padding: 12px 25px;
            font-size: 18px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--dark);
            transform: translateY(-3px);
        }

        /* Chocolate Animation Container */
        .chocolate-animation-container {
            position: relative;
            height: 100%;
            overflow: hidden;
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="home.php">
                <img src="images/logo.png" alt="Chocolate Bliss Logo">
                <span class="ms-2 fs-4 fw-bold">Chocolate Bliss</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link active" href="product.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <div class="ms-3">
                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="dropdown">
                            <a class="btn btn-outline-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> <?php echo $_SESSION['user']; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="login.php"><i class="fas fa-exchange-alt me-2"></i>Switch Account</a></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-3 fw-bold mb-4">Our Chocolate Collection</h1>
                    <p class="lead">Indulge in our premium selection of handcrafted chocolates made with love and the finest ingredients</p>
                    <a href="#products" class="btn btn-accent btn-lg mt-3">Explore Now</a>
                </div>
                <div class="col-md-6 text-center">
                    <img src="https://images.unsplash.com/photo-1575377427642-087cf684f29d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80" 
                         alt="Premium Chocolate Collection" 
                         class="img-fluid hero-product-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Search and Filter -->
    <div class="search-filter-container" id="products">
        <div class="search-filter-box">
            <form method="GET" action="product.php" class="search-form">
                <input type="search" name="search" class="search-input" placeholder="Search for chocolates..." value="<?= htmlspecialchars($search_query) ?>">
                <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
            </form>
            
            <form method="GET" action="product.php" class="filter-section">
                <input type="hidden" name="search" value="<?= htmlspecialchars($search_query) ?>">
                <p class="filter-label">Filter by:</p>
                <select name="category" class="category-select" onchange="this.form.submit()">
                    <option value="all">All Categories</option>
                    <?php
                    $category_result = mysqli_query($conn, "SELECT * FROM categories");
                    while ($cat = mysqli_fetch_assoc($category_result)) {
                        $selected = ($selected_category == $cat['id']) ? 'selected' : '';
                        echo '<option value="' . $cat['id'] . '" ' . $selected . '>' . htmlspecialchars($cat['name']) . '</option>';
                    }
                    ?>
                </select>
            </form>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="product-container">
        <?php
        $result = mysqli_query($conn, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="product-card">';
                echo '<img src="admin_panel/images/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['product_name']) . '" class="product-image" data-bs-toggle="modal" data-bs-target="#productModal" 
                      data-id="' . $row['id'] . '" 
                      data-name="' . htmlspecialchars($row['product_name']) . '" 
                      data-price="₹' . htmlspecialchars($row['product_price']) . '" 
                      data-description="' . htmlspecialchars($row['product_description']) . '" 
                      data-image="admin_panel/images/' . htmlspecialchars($row['image']) . '">';
                echo '<div class="product-info">';
                echo '<h3 class="product-name">' . htmlspecialchars($row['product_name']) . '</h3>';
                echo '<p class="product-price">₹' . htmlspecialchars($row['product_price']) . '</p>';
                
                if (isset($_SESSION['user_id'])) {
                    echo '<form action="add_to_cart_action.php" method="post">';
                    echo '<input type="hidden" name="product_id" value="' . $row['id'] . '">';
                    echo '<input type="hidden" name="product_name" value="' . htmlspecialchars($row['product_name']) . '">';
                    echo '<button type="submit" class="add-to-cart"><i class="fas fa-shopping-cart me-2"></i>Add to Cart</button>';
                    echo '</form>';
                } else {
                    echo '<a href="login.php" class="add-to-cart"><i class="fas fa-shopping-cart me-2"></i>Add to Cart</a>';
                }
                
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="empty-products">';
            echo '<div class="empty-icon"><i class="fas fa-box-open"></i></div>';
            echo '<h3>No products found</h3>';
            if (!empty($search_query)) {
                echo '<p>No products match your search for "' . htmlspecialchars($search_query) . '"</p>';
            }
            echo '</div>';
        }
        ?>
    </div>

    <!-- Product Details Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 chocolate-animation-container">
                            <img id="modalProductImage" src="" alt="Product Image" class="img-fluid rounded">
                            <!-- Chocolate Animation Elements -->
                            <div class="chocolate-particle" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
                            <div class="chocolate-particle" style="top: 60%; left: 80%; animation-delay: 1s;"></div>
                            <div class="chocolate-particle" style="top: 30%; left: 50%; animation-delay: 2s;"></div>
                            <div class="chocolate-flake" style="top: 10%; left: 70%; animation-delay: 0.5s;"></div>
                            <div class="chocolate-flake" style="top: 70%; left: 20%; animation-delay: 1.5s;"></div>
                        </div>
                        <div class="col-md-6">
                            <h3 id="modalProductName" class="mb-3"></h3>
                            <p id="modalProductDescription" class="text-muted mb-4"></p>
                            <h4 id="modalProductPrice" class="text-primary mb-4"></h4>
                            
                            <form id="modalAddToCartForm" action="add_to_cart_action.php" method="post">
                                <input type="hidden" id="modalProductId" name="product_id" value="">
                                <input type="hidden" id="modalProductNameInput" name="product_name" value="">
                                
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Purchase
                                    </a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Cart Button -->
    <a href="add_cart.php" class="cart-float-btn" title="View Cart">
        <i class="fas fa-shopping-cart"></i>
        <?php if ($cart_count > 0): ?>
            <span class="cart-badge"><?= $cart_count ?></span>
        <?php endif; ?>
    </a>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="text-white mb-4">Chocolate Bliss</h4>
                    <p>Crafting premium chocolates with love and care since 2000. Bringing the finest flavors and ingredients to every bite.</p>
                    <div class="mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt me-3"></i>
                            <span>Office No. 120, Star Building, Rajkot</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone me-3"></i>
                            <span>+91 9876543210</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope me-3"></i>
                            <span>chocolates_bliss@info.com</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-links">Customer Service</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Shipping & Returns</a></li>
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-links">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Shop All</a></li>
                        <li><a href="#">Seasonal Collections</a></li>
                        <li><a href="#">Gift Boxes</a></li>
                        <li><a href="#">Best Sellers</a></li>
                        <li><a href="#">Custom Orders</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5 class="footer-links">Newsletter</h5>
                    <p>Subscribe to our newsletter for the latest updates and offers.</p>
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" placeholder="Your Email">
                        <button class="btn btn-accent" type="button">Subscribe</button>
                    </div>
                    <h5 class="footer-links mt-4">Stay Connected</h5>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="copyright text-center">
                <p class="mb-0">© 2025 Chocolate Bliss. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show toast notification if there's a message in URL
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const msg = urlParams.get('msg');
            const productName = urlParams.get('product_name');
            
            if (msg) {
                const toast = document.createElement('div');
                toast.className = 'toast-notification';
                toast.style.display = 'block';
                
                switch(msg) {
                    case 'added':
                        toast.innerHTML = `<i class="fas fa-check-circle me-2"></i> ${productName || 'Product'} added to cart!`;
                        toast.style.backgroundColor = '#28a745';
                        break;
                    case 'exists':
                        toast.innerHTML = `<i class="fas fa-info-circle me-2"></i> ${productName || 'Product'} already in cart!`;
                        toast.style.backgroundColor = '#ffc107';
                        break;
                    case 'error':
                        toast.innerHTML = `<i class="fas fa-times-circle me-2"></i> Error adding to cart`;
                        toast.style.backgroundColor = '#dc3545';
                        break;
                    case 'login_required':
                        toast.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i> Please login to add to cart`;
                        toast.style.backgroundColor = '#dc3545';
                        break;
                }
                
                document.body.appendChild(toast);
                setTimeout(() => {
                    toast.style.display = 'none';
                    document.body.removeChild(toast);
                }, 3000);
            }

            // Initialize product modal
            const productModal = document.getElementById('productModal');
            if (productModal) {
                productModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const productId = button.getAttribute('data-id');
                    const productName = button.getAttribute('data-name');
                    const productPrice = button.getAttribute('data-price');
                    const productDescription = button.getAttribute('data-description');
                    const productImage = button.getAttribute('data-image');
                    
                    document.getElementById('modalProductImage').src = productImage;
                    document.getElementById('modalProductName').textContent = productName;
                    document.getElementById('modalProductPrice').textContent = productPrice;
                    document.getElementById('modalProductDescription').textContent = productDescription;
                    document.getElementById('modalProductId').value = productId;
                    document.getElementById('modalProductNameInput').value = productName;
                });
            }

            // Create floating chocolate elements
            function createChocolateElements() {
                const container = document.querySelector('.chocolate-animation-container');
                if (!container) return;
                
                // Clear existing elements
                const existing = container.querySelectorAll('.chocolate-particle, .chocolate-flake');
                existing.forEach(el => el.remove());
                
                // Create new elements
                for (let i = 0; i < 5; i++) {
                    const particle = document.createElement('div');
                    particle.className = Math.random() > 0.5 ? 'chocolate-particle' : 'chocolate-flake';
                    
                    // Random positioning
                    const top = Math.random() * 80 + 10;
                    const left = Math.random() * 80 + 10;
                    const delay = Math.random() * 3;
                    const size = Math.random() * 15 + 10;
                    
                    particle.style.top = `${top}%`;
                    particle.style.left = `${left}%`;
                    particle.style.animationDelay = `${delay}s`;
                    particle.style.width = `${size}px`;
                    particle.style.height = `${size}px`;
                    
                    container.appendChild(particle);
                }
            }

            // Initialize chocolate animations when modal opens
            if (productModal) {
                productModal.addEventListener('shown.bs.modal', createChocolateElements);
            }
        });
    </script>
</body>
</html>