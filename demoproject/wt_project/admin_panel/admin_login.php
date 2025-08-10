<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "demo");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "adminpass") {
        $_SESSION['admin'] = $username;
        $_SESSION['admin_logged_in']=true;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Chocolate Bliss</title>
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
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    
    .login-container {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      padding: 40px;
      width: 100%;
      max-width: 450px;
    }
    
    .login-title {
      color: var(--primary);
      position: relative;
      padding-bottom: 15px;
      margin-bottom: 30px;
      text-align: center;
    }
    
    .login-title:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 60px;
      height: 3px;
      background-color: var(--accent);
    }
    
    .form-control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 0.25rem rgba(210, 180, 140, 0.25);
    }
    
    .btn-main {
      background-color: var(--primary);
      color: white;
      padding: 10px 25px;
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
    
    .error-message {
      color: #dc3545;
      text-align: center;
      margin-top: 15px;
    }
    </style>
</head>
<body>
  <div class="login-container">
    <h2 class="login-title">Admin Login</h2>
    <form method="POST">
      <div class="mb-4">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-main">Login</button>
      <?php if ($error): ?>
        <div class="error-message mt-3"><?php echo $error; ?></div>
      <?php endif; ?>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>