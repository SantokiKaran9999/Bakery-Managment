<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php
// Start session and connect to database
// Assuming 'connect.php' handles the database connection and assigns it to $conn
include 'connect.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch basic totals
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM register"))['total'];
$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'];
$contact_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact_messages"))['total'];
$category_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories"))['total'];
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];

// --- Enhanced Stats Queries ---

// Total Sales (Total Revenue)
// Sum of 'total_price' from 'orders' where 'status' is 'completed'.
// Make sure 'total_price' is the correct column name for the order total in your 'orders' table.
$total_sales_query = mysqli_query($conn, "SELECT SUM(total_price) AS total_revenue FROM orders WHERE status = 'Delivered'");
$total_sales = mysqli_fetch_assoc($total_sales_query)['total_revenue'];
// If no sales, $total_sales will be null, so set to 0.00
$total_sales = ($total_sales !== null) ? number_format($total_sales, 2) : '0.00';


// Pending Orders
// Assumes 'orders' table has a 'status' column (matching 'pending')
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'pending'"))['total'];


// Out of Stock Products (FIXED QUERY)
// The issue was single quotes around 'quantity', treating it as a literal string.
// Corrected to use backticks or no quotes for column names, assuming 'quantity' is the stock column.


// Recently Added Products
// Fetches the last 5 products added, ordered by 'id' DESC (assuming 'id' is your product primary key)
$recently_added_products_query = mysqli_query($conn, "SELECT product_name FROM products ORDER BY id DESC LIMIT 2");
$recently_added_products = [];
while ($row = mysqli_fetch_assoc($recently_added_products_query)) {
    $recently_added_products[] = $row['product_name'];
}
?>


<?php
include 'connect.php';

// [Keep all your existing PHP code for fetching data]
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Chocolate Bliss</title>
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
    
    .main-content {
      margin-left: 250px;
      padding: 30px;
      width: calc(100% - 250px);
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
    
    .stats-card {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      padding: 30px;
      text-align: center;
      transition: all 0.3s;
      height: 100%;
      border-bottom: 4px solid var(--accent);
    }
    
    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .stats-card i {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 15px;
    }
    
    .stats-card h3 {
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 10px;
      font-weight: 700;
    }
    
    .stats-card p {
      color: var(--secondary);
      font-size: 1.1rem;
      margin-bottom: 0;
    }
    
    .recent-products {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      padding: 30px;
      margin-top: 30px;
    }
    
    .product-list {
      list-style: none;
      padding: 0;
    }
    
    .product-list li {
      padding: 10px 15px;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      align-items: center;
    }
    
    .product-list li:last-child {
      border-bottom: none;
    }
    
    .product-list i {
      color: var(--accent);
      margin-right: 15px;
    }
    </style>
</head>
<body>
  <?php include 'header.php'; ?>
  
  <div class="main-content">
    <h2 class="section-title">Dashboard Overview</h2>
    
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="stats-card">
          <i class="fas fa-users"></i>
          <h3><?php echo $user_count; ?></h3>
          <p>Total Users</p>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-3">
        <div class="stats-card">
          <i class="fas fa-box"></i>
          <h3><?php echo $product_count; ?></h3>
          <p>Total Products</p>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-3">
        <div class="stats-card">
          <i class="fas fa-envelope"></i>
          <h3><?php echo $contact_count; ?></h3>
          <p>Messages</p>
        </div>
      </div>
      
      <div class="col-md-6 col-lg-3">
        <div class="stats-card">
          <i class="fas fa-shopping-cart"></i>
          <h3><?php echo $order_count; ?></h3>
          <p>Total Orders</p>
        </div>
      </div>
    </div>

    
    
    <div class="recent-products">
      <h3 class="section-title">Recently Added Products</h3>
      <?php if (!empty($recently_added_products)): ?>
        <ul class="product-list">
          <?php foreach ($recently_added_products as $product): ?>
            <li>
              <i class="fas fa-cube"></i>
              <?php echo htmlspecialchars($product); ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-center text-muted">No products added recently</p>
      <?php endif; ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>