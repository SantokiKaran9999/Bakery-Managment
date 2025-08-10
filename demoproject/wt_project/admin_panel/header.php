<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  :root {
    --primary: #5C3A21;
    --secondary: #8B4513;
    --light: #F8F1E9;
    --dark: #2A1A0F;
    --accent: #D2B48C;
  }
  
  .sidebar {
    width: 250px;
    background-color: var(--primary);
    color: white;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
    box-shadow: 2px 0 15px rgba(0,0,0,0.1);
    z-index: 1000;
    transition: all 0.3s;
  }
  
  .logo {
    text-align: center;
    padding: 20px 0;
    margin-bottom: 30px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
  }
  
  .logo img {
    max-width: 160px;
    height: auto;
  }
  
  .sidebar a {
    display: flex;
    align-items: center;
    padding: 12px 25px;
    color: white;
    text-decoration: none;
    font-size: 16px;
    transition: all 0.3s;
    margin: 5px 15px;
    border-radius: 8px;
  }
  
  .sidebar a:hover {
    background-color: var(--accent);
    color: var(--dark);
    transform: translateX(5px);
  }
  
  .sidebar a i {
    margin-right: 15px;
    font-size: 18px;
    width: 24px;
    text-align: center;
  }
  
  .sidebar a.active {
    background-color: var(--accent);
    color: var(--dark);
    font-weight: 600;
  }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
<div class="sidebar">
  <div class="logo">
    <img src="images/logo.png" alt="Chocolate Bliss Logo">
  </div>
  <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
    <i class="fas fa-tachometer-alt"></i> Dashboard
  </a>
  <a href="add-product.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'add-product.php' ? 'active' : ''; ?>">
    <i class="fas fa-plus-circle"></i> Add Products
  </a>
  <a href="view-product.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'view-product.php' ? 'active' : ''; ?>">
    <i class="fas fa-box-open"></i> View Products
  </a>
  <a href="add-category.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'add-category.php' ? 'active' : ''; ?>">
    <i class="fas fa-tags"></i> Add Category
  </a>
  <a href="admin_orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_orders.php' ? 'active' : ''; ?>">
    <i class="fas fa-shopping-cart"></i> Orders
  </a>
  <a href="contact_message.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact_message.php' ? 'active' : ''; ?>">
    <i class="fas fa-envelope"></i> Messages
  </a>
  <a href="logout.php">
    <i class="fas fa-sign-out-alt"></i> Logout
  </a>
</div>