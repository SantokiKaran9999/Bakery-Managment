<?php
session_start();
include("connect.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle AJAX quantity update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id_ajax'], $_POST['quantity_ajax'])) {
    $cart_id = intval($_POST['cart_id_ajax']);
    $quantity = max(1, intval($_POST['quantity_ajax']));

    $update_success = mysqli_query($conn, "UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND user_id = $user_id");

    if ($update_success) {
        $item_query = mysqli_query($conn, "SELECT c.quantity, p.product_price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = $cart_id AND c.user_id = $user_id");
        $item_data = mysqli_fetch_assoc($item_query);
        $new_subtotal = $item_data['quantity'] * $item_data['product_price'];

        $total_query = mysqli_query($conn, "SELECT SUM(c.quantity * p.product_price) AS total_sum FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id");
        $total_data = mysqli_fetch_assoc($total_query);
        $new_total = $total_data['total_sum'] ?? 0;

        echo json_encode(['success' => true, 'new_subtotal' => number_format($new_subtotal, 2), 'new_total' => number_format($new_total, 2)]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update quantity.']);
    }
    exit();
}

// Get cart items
$query = "SELECT c.id AS cart_id, c.quantity, p.product_name, p.product_price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $query);

$total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = $row['quantity'] * $row['product_price'];
    $total += $row['subtotal'];
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Chocolate Bliss</title>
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
            background-color: #FFF9F0;
            padding-top: 80px;
        }
        
        .navbar {
            background-color: var(--primary) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .cart-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 50px;
        }
        
        .cart-header {
            border-bottom: 2px solid var(--light);
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .cart-item {
            border-bottom: 1px solid var(--light);
            padding: 20px 0;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .quantity-input {
            width: 60px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
        }
        
        .btn-remove {
            background-color: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            transition: all 0.3s;
        }
        
        .btn-remove:hover {
            background-color: #fa5252;
            transform: translateY(-2px);
        }
        
        .total-section {
            background-color: var(--light);
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .btn-checkout {
            background-color: var(--primary);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-checkout:hover {
            background-color: var(--dark);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px 0;
        }
        
        .empty-cart-icon {
            font-size: 80px;
            color: var(--accent);
            margin-bottom: 20px;
        }
        
        .btn-shop {
            background-color: var(--accent);
            color: var(--dark);
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-shop:hover {
            background-color: var(--secondary);
            color: white;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="home.php">
                <img src="images/logo.png" alt="Chocolate Bliss Logo" height="40">
                <span class="ms-2 fs-5 fw-bold">Chocolate Bliss</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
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

    <!-- Cart Content -->
    <div class="container my-5">
        <div class="cart-container">
            <div class="cart-header">
                <h2><i class="fas fa-shopping-cart me-2"></i> Your Shopping Cart</h2>
            </div>
            
            <?php if (count($items) > 0): ?>
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <img src="admin_panel/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="cart-item-img">
                            </div>
                            <div class="col-md-4">
                                <h5><?= htmlspecialchars($item['product_name']) ?></h5>
                            </div>
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <input type="number" min="1" class="quantity-input me-2" value="<?= htmlspecialchars($item['quantity']) ?>" 
                                           onchange="updateCartQuantity(this)" data-cart-id="<?= htmlspecialchars($item['cart_id']) ?>">
                                    <span>× ₹<?= htmlspecialchars($item['product_price']) ?></span>
                                </div>
                            </div>
                            <div class="col-md-2 text-end">
                                <strong>₹<span class="item-subtotal"><?= htmlspecialchars($item['subtotal']) ?></span></strong>
                            </div>
                            <div class="col-md-1 text-end">
                                <a href="remove_cart.php?id=<?= htmlspecialchars($item['cart_id']) ?>" class="btn-remove">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="total-section">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>Order Summary</h5>
                        </div>
                        <div class="col-md-4 text-end">
                            <h4>Total: ₹<span id="overall-cart-total"><?= htmlspecialchars($total) ?></span></h4>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                    <a href="product.php" class="btn btn-outline-secondary me-3">Continue Shopping</a>
                    <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>
                </div>
            <?php else: ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-basket"></i>
                    </div>
                    <h4>Your cart is empty</h4>
                    <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet</p>
                    <a href="product.php" class="btn btn-shop">Browse Products</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function updateCartQuantity(inputElement) {
            const cartId = inputElement.getAttribute('data-cart-id');
            const newQuantity = inputElement.value;
            const itemSubtotalElement = inputElement.closest('.cart-item').querySelector('.item-subtotal');
            const overallTotalElement = document.getElementById('overall-cart-total');

            fetch('add_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `cart_id_ajax=${cartId}&quantity_ajax=${newQuantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    itemSubtotalElement.textContent = data.new_subtotal;
                    overallTotalElement.textContent = data.new_total;
                } else {
                    alert('Error updating quantity: ' + data.message);
                    inputElement.value = inputElement.getAttribute('value');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                inputElement.value = inputElement.getAttribute('value');
            });
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>