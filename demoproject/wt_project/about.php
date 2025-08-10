<?php
include("connect.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Chocolate Bliss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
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
            overflow-x: hidden;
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
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .dropdown-item {
            transition: all 0.3s;
        }
        
        .dropdown-item:hover {
            background-color: var(--light);
            color: var(--primary);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1493925410384-84f842e616fb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.7) 100%);
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
        }
        
        .chocolate-drip {
            position: absolute;
            width: 150px;
            height: 150px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M50 0 Q60 40 50 80 Q40 120 50 100 Q60 80 50 40 Q40 0 50 0" fill="%23D2B48C"/></svg>');
            background-size: contain;
            background-repeat: no-repeat;
            opacity: 0.8;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        .about-content {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 40px;
            margin-top: 30px;
            position: relative;
            z-index: 1;
            transition: all 0.5s ease;
        }
        
        .about-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .section-title {
            color: var(--primary);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent);
            transform-origin: left;
            animation: lineGrow 1s ease-out;
        }
        
        @keyframes lineGrow {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }
        
        .feature-box {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .feature-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }
        
        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .feature-box:hover::before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            font-size: 50px;
            color: var(--secondary);
            margin-bottom: 20px;
            transition: all 0.5s ease;
        }
        
        .feature-box:hover .feature-icon {
            transform: scale(1.2);
            color: var(--primary);
        }
        
        .stats-box {
            background-color: var(--primary);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .stats-box::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: scale(0);
            transition: transform 0.5s ease;
        }
        
        .stats-box:hover {
            transform: scale(1.05);
        }
        
        .stats-box:hover::before {
            transform: scale(1);
        }
        
        .stats-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }
        
        .stats-number::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.5s ease;
        }
        
        .stats-box:hover .stats-number::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        
        .stats-label {
            font-size: 1.1rem;
            opacity: 0.9;
            transition: all 0.5s ease;
        }
        
        .stats-box:hover .stats-label {
            letter-spacing: 1px;
        }
        
        .chocolate-particle {
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: var(--primary);
            border-radius: 50%;
            opacity: 0.3;
            animation: float 4s ease-in-out infinite;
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
        
        /* Chocolate swirl animation */
        .chocolate-swirl {
            position: absolute;
            width: 100px;
            height: 100px;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M20,50 Q50,20 80,50 Q50,80 20,50" fill="none" stroke="%235C3A21" stroke-width="2"/></svg>');
            background-repeat: no-repeat;
            opacity: 0.1;
            animation: swirl 15s linear infinite;
        }
        
        @keyframes swirl {
            0% { transform: rotate(0deg) scale(1); opacity: 0.1; }
            50% { transform: rotate(180deg) scale(1.5); opacity: 0.3; }
            100% { transform: rotate(360deg) scale(1); opacity: 0.1; }
        }
        
        /* Floating chocolate chips */
        @keyframes float-chip {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        .chocolate-chip {
            position: absolute;
            width: 15px;
            height: 15px;
            background-color: var(--dark);
            border-radius: 50%;
            opacity: 0.5;
            animation: float-chip 4s ease-in-out infinite;
        }
        
        /* Scroll reveal animation */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 1s ease;
        }
        
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Gradient transition for sections */
        .gradient-transition {
            height: 100px;
            background: linear-gradient(to bottom, #FFF9F0, white);
            margin-top: -50px;
            position: relative;
            z-index: 0;
        }
        
        /* Chocolate melting animation for images */
        .chocolate-image {
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .chocolate-image img {
            width: 100%;
            height: 750px; /* Fixed height */
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .chocolate-image:hover img {
            transform: scale(1.05);
        }
        .chocolate-image::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.8s cubic-bezier(0.19, 1, 0.22, 1);
        }
        
        .chocolate-image:hover::after {
            transform: scaleX(1);
        }
        
        /* Chocolate wrapper effect */
        .chocolate-wrapper {
            position: relative;
            overflow: hidden;
        }
        
        .chocolate-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(92,58,33,0.1) 0%, rgba(210,180,140,0.1) 100%);
            z-index: 1;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        .chocolate-wrapper:hover::before {
            opacity: 1;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 100px 0;
            }
            
            .about-content {
                margin-top: 20px;
            }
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
                    <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <!-- Chocolate drips animation -->
        <div class="chocolate-drip" style="top: 10%; left: 10%; animation-delay: 0s;"></div>
        <div class="chocolate-drip" style="top: 30%; right: 15%; animation-delay: 1s;"></div>
        <div class="chocolate-drip" style="bottom: 20%; left: 20%; animation-delay: 2s;"></div>
        
        <!-- Chocolate swirls -->
        <div class="chocolate-swirl" style="top: 20%; left: 5%;"></div>
        <div class="chocolate-swirl" style="bottom: 15%; right: 10%;"></div>
        
        <div class="container hero-content">
            <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInDown">Our Sweet Story</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Crafting moments of pure joy since 2000</p>
        </div>
    </section>

    <!-- Gradient transition -->
    <div class="gradient-transition"></div>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <!-- Chocolate chips floating animation -->
            <div class="chocolate-chip" style="top: 10%; left: 5%; animation-delay: 0s;"></div>
            <div class="chocolate-chip" style="top: 30%; right: 10%; animation-delay: 1s;"></div>
            <div class="chocolate-chip" style="bottom: 20%; left: 15%; animation-delay: 2s;"></div>
            
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0 reveal">
                    <div class="chocolate-wrapper">
                        <div class="chocolate-image">
                            <img src="https://images.unsplash.com/photo-1603532648955-039310d9ed75?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Our Chocolate Factory" class="img-fluid rounded shadow-lg">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal" style="transition-delay: 0.3s;">
                    <div class="about-content">
                        <h2 class="section-title">The Chocolate Bliss Journey</h2>
                        <p class="lead">Founded in 2000 in the vibrant city of Rajkot, Chocolate Bliss began as a dream to redefine the chocolate experience in India.</p>
                        <p>What started as a humble setup with a passionate team has grown into a beloved brand known for its uncompromising quality and innovative flavors. Every batch is crafted with meticulous care, focusing on perfecting the rich, smooth texture that has become our signature.</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6 mb-4">
                                <div class="feature-box">
                                    <div class="feature-icon">
                                        <i class="fas fa-seedling"></i>
                                    </div>
                                    <h4>Premium Ingredients</h4>
                                    <p>We source the finest cocoa beans from ethical suppliers globally.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="feature-box">
                                    <div class="feature-icon">
                                        <i class="fas fa-hand-holding-heart"></i>
                                    </div>
                                    <h4>Handcrafted</h4>
                                    <p>Each piece is carefully crafted by our skilled chocolatiers.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Promise Section -->
    <section class="py-5 bg-light position-relative">
        <!-- Chocolate particles background -->
        <div class="chocolate-particle" style="top: 10%; left: 5%; animation-delay: 0s;"></div>
        <div class="chocolate-particle" style="top: 20%; right: 10%; animation-delay: 1s;"></div>
        <div class="chocolate-particle" style="bottom: 30%; left: 15%; animation-delay: 2s;"></div>
        
        <div class="container">
            <div class="text-center mb-5 reveal">
                <h2 class="section-title">Our Promise to You</h2>
                <p class="lead">Quality, craftsmanship, and innovation in every bite</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 reveal" style="transition-delay: 0.2s;">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Pure Indulgence</h4>
                        <p>Creating chocolates that are a true escape, a moment just for you.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal" style="transition-delay: 0.4s;">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4>Uncompromising Quality</h4>
                        <p>From bean to bar, every step is rigorously monitored for excellence.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal" style="transition-delay: 0.6s;">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Constant Evolution</h4>
                        <p>Always striving to bring you new and exciting chocolate experiences.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 position-relative">
        <!-- Chocolate swirls -->
        <div class="chocolate-swirl" style="top: 10%; left: 5%;"></div>
        <div class="chocolate-swirl" style="bottom: 20%; right: 10%;"></div>
        
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 reveal" style="transition-delay: 0.1s;">
                    <div class="stats-box">
                        <div class="stats-number">24+</div>
                        <div class="stats-label">Years of Excellence</div>
                    </div>
                </div>
                <div class="col-md-3 reveal" style="transition-delay: 0.3s;">
                    <div class="stats-box">
                        <div class="stats-number">100+</div>
                        <div class="stats-label">Unique Creations</div>
                    </div>
                </div>
                <div class="col-md-3 reveal" style="transition-delay: 0.5s;">
                    <div class="stats-box">
                        <div class="stats-number">50K+</div>
                        <div class="stats-label">Happy Customers</div>
                    </div>
                </div>
                <div class="col-md-3 reveal" style="transition-delay: 0.7s;">
                    <div class="stats-box">
                        <div class="stats-number">5+</div>
                        <div class="stats-label">Global Partners</div>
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
        // Scroll reveal animation
        function reveal() {
            const reveals = document.querySelectorAll(".reveal");
            
            for (let i = 0; i < reveals.length; i++) {
                const windowHeight = window.innerHeight;
                const elementTop = reveals[i].getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                } else {
                    reveals[i].classList.remove("active");
                }
            }
        }
        
        window.addEventListener("scroll", reveal);
        
        // Initialize animation on page load
        document.addEventListener("DOMContentLoaded", function() {
            reveal();
            
            // Chocolate particle animation
            function createChocolateParticles() {
                const container = document.body;
                const particleCount = 15;
                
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
            }
            
            createChocolateParticles();
            
            // Chocolate melting effect for images
            const chocolateImages = document.querySelectorAll('.chocolate-image');
            chocolateImages.forEach(img => {
                img.addEventListener('mouseenter', () => {
                    const wrapper = img.closest('.chocolate-wrapper');
                    if (wrapper) {
                        wrapper.style.transform = 'translateY(-5px)';
                    }
                });
                
                img.addEventListener('mouseleave', () => {
                    const wrapper = img.closest('.chocolate-wrapper');
                    if (wrapper) {
                        wrapper.style.transform = 'translateY(0)';
                    }
                });
            });
        });
    </script>
</body>
</html>