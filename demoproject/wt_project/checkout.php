<?php
session_start();
include("connect.php"); // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = ''; // For success/error messages
$message_type = ''; // 'success' or 'error'

// --- Handle Order Placement ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // Get user's cart items
    $cart_query = mysqli_query($conn, "
        SELECT c.*, p.product_quantity, p.product_name, p.image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = $user_id
    ");

    if (!$cart_query || mysqli_num_rows($cart_query) === 0) {
        $message = 'Your cart is empty! Please add items before checking out.';
        $message_type = 'error';
    } else {
        // Begin transaction
        mysqli_begin_transaction($conn);

        try {
            while ($item = mysqli_fetch_assoc($cart_query)) {
                $product_id = $item['product_id'];
                $quantity = $item['quantity'];
                $product_price = $item['product_price'];
                $total_price_item = $product_price * $quantity; // Total for this specific item

                // Check if there's enough stock
                if ($item['product_quantity'] < $quantity) {
                    throw new Exception("Insufficient stock for: " . htmlspecialchars($item['product_name']) . ". Available: " . $item['product_quantity']);
                }

                // Insert into orders table
                // Ensure your 'orders' table has 'user_id', 'product_id', 'quantity', 'total_price', 'status', 'order_date' columns
                $insert_order_stmt = mysqli_prepare($conn, "
                    INSERT INTO orders (user_id, product_id, quantity, total_price, status, order_date)
                    VALUES (?, ?, ?, ?, 'Pending', NOW())
                ");
                mysqli_stmt_bind_param($insert_order_stmt, "iiid", $user_id, $product_id, $quantity, $total_price_item);

                if (!mysqli_stmt_execute($insert_order_stmt)) {
                    throw new Exception("Failed to insert order for product: " . htmlspecialchars($item['product_name']) . ". Error: " . mysqli_error($conn));
                }
                mysqli_stmt_close($insert_order_stmt);

                // Update product stock
                $update_stock_stmt = mysqli_prepare($conn, "
                    UPDATE products
                    SET product_quantity = product_quantity - ?
                    WHERE id = ?
                ");
                mysqli_stmt_bind_param($update_stock_stmt, "ii", $quantity, $product_id);

                if (!mysqli_stmt_execute($update_stock_stmt)) {
                    throw new Exception("Failed to update stock for product: " . htmlspecialchars($item['product_name']) . ". Error: " . mysqli_error($conn));
                }
                mysqli_stmt_close($update_stock_stmt);
            }

            // Clear user's cart after successful order
            $clear_cart_stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
            mysqli_stmt_bind_param($clear_cart_stmt, "i", $user_id);
            if (!mysqli_stmt_execute($clear_cart_stmt)) {
                throw new Exception("Failed to clear cart. Error: " . mysqli_error($conn));
            }
            mysqli_stmt_close($clear_cart_stmt);

            // Commit transaction
            mysqli_commit($conn);
            $message = '🎉 Thank you! Your order has been placed successfully.';
            $message_type = 'success';

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = 'Checkout failed: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// --- Fetch Cart Items for Display (always do this, even after an order attempt) ---
$cart_items = [];
$total_cart_amount = 0;
$cart_display_query = mysqli_query($conn, "
    SELECT c.id AS cart_item_id, c.quantity, p.product_name, p.product_price, p.image
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $user_id
");

if ($cart_display_query) {
    while ($row = mysqli_fetch_assoc($cart_display_query)) {
        $subtotal = $row['quantity'] * $row['product_price'];
        $total_cart_amount += $subtotal;
        $cart_items[] = array_merge($row, ['subtotal' => $subtotal]);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Chocolate Bliss</title>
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
    
    .checkout-section {
      padding: 60px 0;
    }
    
    .checkout-container {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      padding: 40px;
    }
    
    .section-title {
      color: var(--primary);
      position: relative;
      padding-bottom: 15px;
      margin-bottom: 30px;
      text-align: center;
    }
    
    .section-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background-color: var(--accent);
    }
    
    .order-summary-item {
      display: flex;
      align-items: center;
      padding: 15px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .order-summary-item:last-child {
      border-bottom: none;
    }
    
    .order-summary-item img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 20px;
    }
    
    .item-details {
      flex-grow: 1;
    }
    
    .item-details h5 {
      color: var(--dark);
      margin-bottom: 5px;
    }
    
    .item-price {
      font-weight: bold;
      color: var(--secondary);
    }
    
    .total-section {
      background-color: var(--light);
      padding: 20px;
      border-radius: 10px;
      margin-top: 30px;
      font-size: 1.2rem;
      font-weight: bold;
    }
    
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 0.25rem rgba(210, 180, 140, 0.25);
    }
    
    .btn-main {
      background-color: var(--primary);
      color: white;
      padding: 12px 25px;
      border-radius: 50px;
      font-weight: 600;
      transition: all 0.3s;
      width: 100%;
    }
    
    .btn-main:hover {
      background-color: var(--dark);
      color: white;
      transform: translateY(-3px);
    }
    
    .btn-outline-main {
      background-color: transparent;
      border: 2px solid var(--primary);
      color: var(--primary);
    }
    
    .btn-outline-main:hover {
      background-color: var(--primary);
      color: white;
    }
    
    .form-check-input:checked {
      background-color: var(--primary);
      border-color: var(--primary);
    }
    
    .empty-cart-message {
      text-align: center;
      padding: 40px;
    }
    
    .empty-cart-message i {
      font-size: 3rem;
      color: var(--accent);
      margin-bottom: 20px;
    }
    
    /* Modal Styles */
    .custom-modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 10000;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    
    .custom-modal-overlay.active {
      opacity: 1;
      visibility: visible;
    }
    
    .custom-modal-content {
      background: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      max-width: 500px;
      width: 90%;
      text-align: center;
    }
    
    .custom-modal-content h3 {
      color: var(--primary);
      margin-bottom: 20px;
    }
    
    .custom-modal-content.success h3 {
      color: #28a745;
    }
    
    .custom-modal-content.error h3 {
      color: #dc3545;
    }
    
    .custom-modal-content p {
      color: var(--dark);
      margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
      .checkout-container {
        padding: 20px;
      }
      
      .order-summary-item {
        flex-direction: column;
        text-align: center;
      }
      
      .order-summary-item img {
        margin-right: 0;
        margin-bottom: 15px;
      }
    }
    </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      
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

  <section class="checkout-section">
    <div class="container">
      <div class="checkout-container">
        <h2 class="section-title"><i class="fas fa-shopping-bag me-2"></i> Checkout</h2>
        
        <?php if (empty($cart_items)): ?>
          <div class="empty-cart-message">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any delicious chocolates to your cart yet!</p>
            <a href="product.php" class="btn btn-main mt-3"><i class="fas fa-arrow-left me-2"></i> Continue Shopping</a>
          </div>
        <?php else: ?>
          <form action="checkout.php" method="POST">
            <div class="row">
              <div class="col-lg-7 mb-5 mb-lg-0">
                <h3 class="section-title">Order Summary</h3>
                
                <div class="order-summary-list">
                  <?php foreach ($cart_items as $item): ?>
                    <div class="order-summary-item">
                      <img src="admin_panel/images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                      <div class="item-details">
                        <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                        <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                        <p class="item-price">₹<?php echo number_format($item['subtotal'], 2); ?></p>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
                
                <div class="total-section d-flex justify-content-between">
                  <span>Total:</span>
                  <span>₹<?php echo number_format($total_cart_amount, 2); ?></span>
                </div>
              </div>
              
              <div class="col-lg-5">
                <h3 class="section-title">Shipping Details</h3>
                
                <div class="mb-4">
                  <label for="fullName" class="form-label">Full Name</label>
                  <input type="text" class="form-control" id="fullName" name="fullName" required>
                </div>
                
                <div class="mb-4">
                  <label for="address" class="form-label">Address</label>
                  <input type="text" class="form-control" id="address" name="address" required>
                </div>
                
                <div class="row mb-4">
                  <div class="col-md-6">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control" id="city" name="city" required>
                  </div>
                  <div class="col-md-6">
                    <label for="zip" class="form-label">Zip Code</label>
                    <input type="text" class="form-control" id="zip" name="zip" required>
                  </div>
                </div>
                
                <div class="mb-4">
                  <label for="phone" class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
                
                <h3 class="section-title">Payment Method</h3>
                <div class="form-check mb-3">
                  <input class="form-check-input" type="radio" name="paymentMethod" id="cod" value="COD" checked>
                  <label class="form-check-label" for="cod">
                    <i class="fas fa-money-bill-wave me-2"></i> Cash on Delivery
                  </label>
                </div>
                <div class="form-check mb-4">
                  <input class="form-check-input" type="radio" name="paymentMethod" id="online" value="Online" disabled>
                  <label class="form-check-label" for="online">
                    <i class="fas fa-credit-card me-2"></i> Online Payment (Coming Soon)
                  </label>
                </div>
                
                <div class="d-grid gap-3">
                  <button type="submit" name="place_order" class="btn btn-main">
                    <i class="fas fa-check-circle me-2"></i> Place Order
                  </button>
                  <a href="add_cart.php" class="btn btn-outline-main">
                    <i class="fas fa-shopping-cart me-2"></i> Back to Cart
                  </a>
                </div>
              </div>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </section>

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
          <h5 class="footer-links">Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="#">Shop All</a></li>
            <li><a href="#">Seasonal Collections</a></li>
            <li><a href="#">Gift Boxes</a></li>
            <li><a href="#">Best Sellers</a></li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-4">
          <h5 class="footer-links">Newsletter</h5>
          <p>Subscribe to our newsletter for the latest updates and offers.</p>
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Your Email">
            <button class="btn btn-accent" type="button">Subscribe</button>
          </div>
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

  <div class="custom-modal-overlay" id="confirmationModalOverlay">
    <div class="custom-modal-content" id="confirmationModalContent">
      <h3 id="modalTitle"></h3>
      <p id="modalMessage"></p>
      <button type="button" class="btn btn-main" id="modalCloseButton">
        <i class="fas fa-arrow-left me-2"></i> Continue Shopping
      </button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // PHP message passing to JavaScript for the modal
    const message = "<?php echo $message; ?>";
    const messageType = "<?php echo $message_type; ?>";

    document.addEventListener('DOMContentLoaded', () => {
      const modalOverlay = document.getElementById('confirmationModalOverlay');
      const modalContent = document.getElementById('confirmationModalContent');
      const modalTitle = document.getElementById('modalTitle');
      const modalMessage = document.getElementById('modalMessage');
      const modalCloseButton = document.getElementById('modalCloseButton');

      if (message) {
        modalTitle.textContent = messageType === 'success' ? 'Order Placed Successfully!' : 'Order Failed';
        modalMessage.innerHTML = message;

        if (messageType === 'success') {
          modalContent.classList.add('success');
          // Update the button link to go to the products page
          modalCloseButton.onclick = () => { window.location.href = 'product.php'; };
        } else {
          modalContent.classList.add('error');
          // Update the button link to go back to the cart
          modalCloseButton.onclick = () => { window.location.href = 'add_cart.php'; };
        }

        modalOverlay.classList.add('active');
      }

      // Close modal on overlay click
      modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) {
          modalOverlay.classList.remove('active');
          if (messageType === 'success') {
            window.location.href = 'product.php';
          }
        }
      });
    });
  </script>
</body>
</html>