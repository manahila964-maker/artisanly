<?php include('auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - ARTISANLY</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">  
</head>
<body style="background-color: #F3F3F3;">

    <header class="navbar">
            <div class="logo-container">
                <a href="index.php">
        <img src="images/ar.png" alt="Logo" style="height: 40px; width: auto; object-fit: contain; border-radius: 15px;">
                </a>
            </div>
            
            <nav class="nav-links">
                <a href="index.php" >Home</a>
                <a href="product.php">Products</a>
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle">Categories <i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="product.php?category=Wall Decor">Wall Decor</a></li>
                        <li><a href="product.php?category=Lamps">Lamps</a></li>
                        <li><a href="product.php?category=Tableware">Tableware</a></li>
                        <li><a href="product.php?category=Resin Art">Resin Art</a></li>
                    </ul>
                </div>
                <a href="contact.php">Contact us</a>
                <a href="cart.php" class="cart-link"><i class="fa-solid fa-basket-shopping"></i> Cart</a>
                <?php if (isset($_SESSION['username'])): ?>
        <a href="profile.php" class="nav-auth-btn">My Account</a>
    <?php else: ?>
        <a href="login.php" class="nav-auth-btn">Login</a>
    <?php endif; ?>
            </nav>
            
        </header>
        
    <div class="landscape-page-bg">
        
        <div class="landscape-card-container">
            
          <div class="card-left-panel">
    <!-- Background Image Layer -->
    <img src="images/contact.png" alt="Contact Us Banner" class="panel-bg-image">
    
    <!-- Content Overlay Container -->
    <div class="panel-content-overlay">
        <div class="branding-header">
            <span class="sub-brand">ARTISANLY</span>
            <h1 class="script-title">Contact</h1>
            <h2 class="main-title">US NOW</h2>
        </div>
        <div class="card-footer-handle">
            @artisanly
        </div>
    </div>
</div>
            <div class="card-right-panel">
                <div class="info-floating-box">
                    
                    <a href="tel:+923004567890" class="capsule-link">
                        <div class="capsule-icon-circle">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <span class="capsule-text">+92 300 1234567</span>
                    </a>

                    <a href="mailto:artisanly@gmail.com" class="capsule-link">
                        <div class="capsule-icon-circle">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <span class="capsule-text">artisanly@gmail.com</span>
                    </a>

                    <a href="https://www.artisanly.com" target="_blank" class="capsule-link">
                        <div class="capsule-icon-circle">
                            <i class="fa-solid fa-globe"></i>
                        </div>
                        <span class="capsule-text">www.artisanly.com</span>
                    </a>

                    <div class="capsule-link ">
                        <div class="capsule-icon-circle">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <span class="capsule-text">Hyderabad, Pakistan</span>
                    </div>

                </div>
            </div>

        </div>

    </div>

  <div style="min-height: 60vh;">

    <footer class="footer">
       <div class="footer-top-copyright">
            &copy; 2026 Artisanly | Showcasing the Heart Behind the Art
        </div>
        
        <div class="footer-container">
            <div class="footer-col brand-col">
                <h3>Artisanly</h3>
                <p>Artisanlyis a marketplace dedicated to promoting talented artisans and showcasing handmade creations including embroidery, resin art, paintings, and home décor items.</p>
                
                
            </div>

            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Products</a></li>
                    <li><a href="#dropdown-toggle">Categories</a></li>
                    <li><a href="#about-section">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Categories</h3>
                <ul>
                    <li><a href="product.php?category=Wall Decor">Wall Decor</a></li>
                    <li><a href="product.php?category=Lamps">Lamps</a></li>
                    <li><a href="product.php?category=Tableware">Tableware</a></li>
                    <li><a href="product.php?category=Resin Art">Resin Art</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Customer Support</h3>
                <ul>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Return Policy</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; Artisanly. All Rights Reserved.
        </div>
    </footer>
    
</div> 

</body>
</html>