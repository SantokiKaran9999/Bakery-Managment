<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = trim($_POST['uname']);
    $email = trim($_POST['uemail']);
    $mobile = trim($_POST['umobileno']);
    $pass = $_POST['upass'];
    $confirm_pass = $_POST['cpass'];

    $errors = [];

    if (empty($name)) {
        $errors[] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Username can only contain letters and spaces.";
    } elseif (strlen($name) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($mobile)) {
        $errors[] = "Mobile number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Mobile number must be exactly 10 digits.";
    }

    if (empty($pass)) {
        $errors[] = "Password is required.";
    } elseif (strlen($pass) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $pass)) {
        $errors[] = "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
    }

    if (empty($confirm_pass)) {
        $errors[] = "Confirm password is required.";
    } elseif ($pass !== $confirm_pass) {
        $errors[] = "Passwords do not match.";
    }

    if (!empty($errors)) {
        echo "<script>alert('" . implode("\\n", $errors) . "');</script>";
    } else {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO register (name, email, mobile, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $mobile, $hashed_pass);

        if ($stmt->execute()) {
            $_SESSION['user'] = $name;
            $_SESSION['user_id'] = $stmt->insert_id;
            echo "<script>alert('Registration successful!'); window.location.href='home.php';</script>";
            exit();
        } else {
            if ($conn->errno == 1062) {
                echo "<script>alert('Error: Email or mobile number already registered.');</script>";
            } else {
                echo "<script>alert('Error: " . $stmt->error . "');</script>";
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Chocolate Bliss</title>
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
        
        .register-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 40px;
            max-width: 500px;
            margin: 50px auto;
        }
        
        .register-title {
            color: var(--primary);
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .register-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--accent);
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.25rem rgba(210, 180, 140, 0.25);
        }
        
        .btn-register {
            background-color: var(--primary);
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            background-color: var(--dark);
            transform: translateY(-3px);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: var(--dark);
        }
        
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .login-link a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }
        
        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: -15px;
            margin-bottom: 15px;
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

    <!-- Register Form -->
    <div class="container">
        <div class="register-container">
            <h2 class="register-title"><i class="fas fa-user-plus me-2"></i> Register</h2>
            <form method="POST" onsubmit="return validateForm()">
                <div class="form-group">
                    <input type="text" class="form-control" id="uname" name="uname" placeholder="Your Username" 
                           minlength="3" pattern="^[a-zA-Z\s]+$" title="Username can only contain letters and spaces, and be at least 3 characters long." required>
                    <div class="error-message" id="uname-error"></div>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" id="uemail" name="uemail" placeholder="Your Email" required>
                    <div class="error-message" id="uemail-error"></div>
                </div>
                <div class="form-group">
                    <input type="tel" class="form-control" id="umobileno" name="umobileno" placeholder="Your Mobile Number" 
                           pattern="[0-9]{10}" title="Mobile number must be exactly 10 digits." required>
                    <div class="error-message" id="umobileno-error"></div>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="upass" name="upass" placeholder="Password" 
                           minlength="8" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$" 
                           title="Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character." required>
                    <div class="error-message" id="upass-error"></div>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="cpass" name="cpass" placeholder="Confirm Password" required>
                    <div class="error-message" id="cpass-error"></div>
                </div>
                <button type="submit" name="submit" class="btn btn-register">Register</button>
                <div class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function validateForm() {
            let isValid = true;
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

            const uname = document.getElementById('uname');
            const uemail = document.getElementById('uemail');
            const umobileno = document.getElementById('umobileno');
            const upass = document.getElementById('upass');
            const cpass = document.getElementById('cpass');

            if (uname.value.trim() === '') {
                document.getElementById('uname-error').textContent = 'Username is required.';
                isValid = false;
            } else if (uname.value.trim().length < 3) {
                document.getElementById('uname-error').textContent = 'Username must be at least 3 characters long.';
                isValid = false;
            } else if (!/^[a-zA-Z\s]+$/.test(uname.value.trim())) {
                document.getElementById('uname-error').textContent = 'Username can only contain letters and spaces.';
                isValid = false;
            }

            if (uemail.value.trim() === '') {
                document.getElementById('uemail-error').textContent = 'Email is required.';
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(uemail.value.trim())) {
                document.getElementById('uemail-error').textContent = 'Please enter a valid email address.';
                isValid = false;
            }

            if (umobileno.value.trim() === '') {
                document.getElementById('umobileno-error').textContent = 'Mobile number is required.';
                isValid = false;
            } else if (!/^[0-9]{10}$/.test(umobileno.value.trim())) {
                document.getElementById('umobileno-error').textContent = 'Mobile number must be exactly 10 digits.';
                isValid = false;
            }

            const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            if (upass.value === '') {
                document.getElementById('upass-error').textContent = 'Password is required.';
                isValid = false;
            } else if (upass.value.length < 8) {
                document.getElementById('upass-error').textContent = 'Password must be at least 8 characters long.';
                isValid = false;
            } else if (!passwordPattern.test(upass.value)) {
                document.getElementById('upass-error').textContent = 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.';
                isValid = false;
            }

            if (cpass.value === '') {
                document.getElementById('cpass-error').textContent = 'Confirm password is required.';
                isValid = false;
            } else if (upass.value !== cpass.value) {
                document.getElementById('cpass-error').textContent = 'Passwords do not match.';
                isValid = false;
            }

            return isValid;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>