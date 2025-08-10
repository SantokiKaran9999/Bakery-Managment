<?php
include("connect.php");
session_start();

// Initialize variables
$name = $email = $address = $number = $message = '';
$field_errors = [];
$form_feedback_message = '';
$feedback_type = '';

if ($_SERVER["REQUEST_METHOD"] == 'POST' && isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $number = mysqli_real_escape_string($conn, trim($_POST['number']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));

    // Validation
    if (empty($name)) {
        $field_errors['name'] = "Name is required.";
    }
    if (empty($email)) {
        $field_errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $field_errors['email'] = "Invalid email format.";
    }
    if (empty($number)) {
        $field_errors['number'] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $number)) {
        $field_errors['number'] = "Phone number must be exactly 10 digits.";
    }
    if (empty($message)) {
        $field_errors['message'] = "Message is required.";
    }

    if (empty($field_errors)) {
        $sql = "INSERT INTO contact_messages (name, email, address, phone_number, message) VALUES ('$name', '$email', '$address', '$number', '$message')";
        
        if (mysqli_query($conn, $sql)) {
            $form_feedback_message = "Thanks for contacting us! Your message has been sent successfully.";
            $feedback_type = "success";
            $name = $email = $address = $number = $message = '';
        } else {
            $form_feedback_message = "Error: Could not send your message. Please try again.";
            $feedback_type = "danger";
        }
    } else {
        $form_feedback_message = "Please correct the errors below.";
        $feedback_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Chocolate Bliss</title>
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
    
    .contact-section {
      padding: 100px 0;
    }
    
    .contact-form {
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
    }
    
    .btn-main:hover {
      background-color: var(--dark);
      color: white;
      transform: translateY(-3px);
    }
    
    .contact-info-box {
      background-color: white;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      padding: 30px;
      height: 100%;
    }
    
    .contact-info-icon {
      font-size: 24px;
      color: var(--secondary);
      margin-right: 15px;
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

    /* Floating Chocolate Animations */
.chocolate-particle {
    position: absolute;
    width: 20px;
    height: 20px;
    background-color: var(--primary);
    border-radius: 50%;
    opacity: 0.3;
    animation: float 6s ease-in-out infinite;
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

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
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
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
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

  <!-- Contact Section -->
  <section class="contact-section">
    <div class="container">
      <h2 class="section-title">Contact Us</h2>
      <p class="text-center mb-5">Have questions? We'd love to hear from you!</p>
      
      <div class="row">
        <div class="col-lg-7 mb-5 mb-lg-0">
          <div class="contact-form">
            <?php if (!empty($form_feedback_message)): ?>
              <div class="alert alert-<?php echo $feedback_type; ?> mb-4">
                <?php echo $form_feedback_message; ?>
              </div>
            <?php endif; ?>
            
            <form method="POST" action="contact.php">
              <div class="row">
                <div class="col-md-6 mb-4">
                  <label for="name" class="form-label">Your Name</label>
                  <input type="text" class="form-control <?php echo isset($field_errors['name']) ? 'is-invalid' : ''; ?>" 
                         id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                  <?php if (isset($field_errors['name'])): ?>
                    <div class="invalid-feedback"><?php echo $field_errors['name']; ?></div>
                  <?php endif; ?>
                </div>
                <div class="col-md-6 mb-4">
                  <label for="email" class="form-label">Email Address</label>
                  <input type="email" class="form-control <?php echo isset($field_errors['email']) ? 'is-invalid' : ''; ?>" 
                         id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                  <?php if (isset($field_errors['email'])): ?>
                    <div class="invalid-feedback"><?php echo $field_errors['email']; ?></div>
                  <?php endif; ?>
                </div>
              </div>
              
              <div class="mb-4">
                <label for="address" class="form-label">Address (Optional)</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>">
              </div>
              
              <div class="mb-4">
                <label for="number" class="form-label">Phone Number</label>
                <input type="tel" class="form-control <?php echo isset($field_errors['number']) ? 'is-invalid' : ''; ?>" 
                       id="number" name="number" value="<?php echo htmlspecialchars($number); ?>" required>
                <?php if (isset($field_errors['number'])): ?>
                  <div class="invalid-feedback"><?php echo $field_errors['number']; ?></div>
                <?php endif; ?>
              </div>
              
              <div class="mb-4">
                <label for="message" class="form-label">Your Message</label>
                <textarea class="form-control <?php echo isset($field_errors['message']) ? 'is-invalid' : ''; ?>" 
                          id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                <?php if (isset($field_errors['message'])): ?>
                  <div class="invalid-feedback"><?php echo $field_errors['message']; ?></div>
                <?php endif; ?>
              </div>
              
              <button type="submit" name="submit" class="btn btn-main">Send Message</button>
            </form>
          </div>
        </div>
        
        <div class="col-lg-5">
          <div class="contact-info-box">
            <h4 class="mb-4">Get in Touch</h4>
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-map-marker-alt contact-info-icon"></i>
              <div>
                <h5>Our Location</h5>
                <p>Office No. 120, Star Building, Rajkot</p>
              </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-phone contact-info-icon"></i>
              <div>
                <h5>Call Us</h5>
                <p>+91 9876543210</p>
              </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
              <i class="fas fa-envelope contact-info-icon"></i>
              <div>
                <h5>Email Us</h5>
                <p>chocolates_bliss@info.com</p>
              </div>
            </div>
            
            <div class="d-flex align-items-start">
              <i class="fas fa-clock contact-info-icon"></i>
              <div>
                <h5>Working Hours</h5>
                <p>Monday - Saturday: 9:00 AM - 8:00 PM</p>
                <p>Sunday: 10:00 AM - 6:00 PM</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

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
// Create floating chocolate elements
function createChocolateElements() {
    const container = document.body;
    const particleCount = 15;
    const flakeCount = 10;
    
    // Create chocolate particles (dots)
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement("div");
        particle.className = "chocolate-particle";
        
        // Random position
        const posX = Math.random() * 100;
        const posY = Math.random() * 100;
        
        // Random size
        const size = Math.random() * 10 + 5;
        
        // Random animation duration and delay
        const duration = Math.random() * 5 + 3;
        const delay = Math.random() * 5;
        
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        particle.style.left = `${posX}%`;
        particle.style.top = `${posY}%`;
        particle.style.animationDuration = `${duration}s`;
        particle.style.animationDelay = `${delay}s`;
        particle.style.opacity = Math.random() * 0.5 + 0.1;
        
        container.appendChild(particle);
    }
    
    // Create chocolate flakes
    for (let i = 0; i < flakeCount; i++) {
        const flake = document.createElement("div");
        flake.className = "chocolate-flake";
        
        // Random position
        const posX = Math.random() * 100;
        const posY = Math.random() * 100;
        
        // Random size
        const size = Math.random() * 20 + 15;
        
        // Random animation duration and delay
        const duration = Math.random() * 8 + 5;
        const delay = Math.random() * 5;
        
        flake.style.width = `${size}px`;
        flake.style.height = `${size}px`;
        flake.style.left = `${posX}%`;
        flake.style.top = `${posY}%`;
        flake.style.animationDuration = `${duration}s`;
        flake.style.animationDelay = `${delay}s`;
        flake.style.opacity = Math.random() * 0.6 + 0.2;
        
        container.appendChild(flake);
    }
    
    // Create bouncing chocolate ball
    const ball = document.createElement("div");
    ball.className = "chocolate-ball";
    ball.style.bottom = "20px";
    ball.style.left = "20px";
    container.appendChild(ball);
    
    // Make ball draggable
    let isDragging = false;
    let offsetX, offsetY;
    
    ball.addEventListener('mousedown', (e) => {
        isDragging = true;
        offsetX = e.clientX - ball.getBoundingClientRect().left;
        offsetY = e.clientY - ball.getBoundingClientRect().top;
        ball.style.animation = 'none';
        ball.style.cursor = 'grabbing';
    });
    
    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        
        ball.style.left = `${e.clientX - offsetX}px`;
        ball.style.top = `${e.clientY - offsetY}px`;
        ball.style.bottom = 'auto';
        ball.style.right = 'auto';
    });
    
    document.addEventListener('mouseup', () => {
        if (isDragging) {
            isDragging = false;
            ball.style.animation = 'bounce 2s ease infinite';
            ball.style.cursor = 'grab';
        }
    });
    
    // Ball click effect
    ball.addEventListener('click', () => {
        if (isDragging) return;
        
        // Create burst effect
        for (let i = 0; i < 10; i++) {
            const piece = document.createElement("div");
            piece.className = "chocolate-particle";
            piece.style.width = '15px';
            piece.style.height = '15px';
            piece.style.position = 'fixed';
            piece.style.left = ball.getBoundingClientRect().left + 'px';
            piece.style.top = ball.getBoundingClientRect().top + 'px';
            piece.style.animation = `explode-${i%2} 0.5s ease-out forwards`;
            
            // Add explode animation
            const style = document.createElement("style");
            style.textContent = `
                @keyframes explode-0 {
                    100% { transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px); opacity: 0; }
                }
                @keyframes explode-1 {
                    100% { transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
            
            document.body.appendChild(piece);
            setTimeout(() => piece.remove(), 500);
        }
    });
}

// Initialize animations when page loads
document.addEventListener('DOMContentLoaded', createChocolateElements);
</script>
</body>
</html>