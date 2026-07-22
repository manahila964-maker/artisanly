<?php include('auth.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARTISANLY -nGlobal Crafts</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #F3F3F3;">

        <?php if(!empty($message)) echo $message; ?>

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

        <section class="hero-section" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)), url('images/bg.png');">
            <div class="hero-content">
                <h1>Welcome to Artisanly</h1>
                <p>Showcasing the Heart Behind the Art</p>

                <a href="product.php"> <button class="shop-now-btn">Shop Now</button></a>
            </div>
        </section>

       <section class="categories-section">
        <div class="categories-container">
            <h2 class="categories-title">Collections</h2>
            <div class="categories-grid">
                
                <a href="product.php?category=Wall Decor" class="category-card <?php echo $category == 'Wall Decor' ? 'active-card' : ''; ?>">
                    <div class="category-icon-wrapper">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <h3>Wall Decor</h3>
                    <p>Artistic tapestries & frames</p>
                </a>

                <a href="product.php?category=Lamps" class="category-card <?php echo $category == 'Lamps' ? 'active-card' : ''; ?>">
                    <div class="category-icon-wrapper">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <h3>Lamps</h3>
                    <p>Exquisite ambient lighting</p>
                </a>

                <a href="product.php?category=Tableware" class="category-card <?php echo $category == 'Tableware' ? 'active-card' : ''; ?>">
                    <div class="category-icon-wrapper">
                        <i class="fa-solid fa-wine-glass"></i>
                    </div>
                    <h3>Tableware</h3>
                    <p>Hand-carved premium dining utensils</p>
                </a>

                <a href="product.php?category=Resin Art" class="category-card <?php echo $category == 'Resin Art' ? 'active-card' : ''; ?>">
                    <div class="category-icon-wrapper">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h3>Resin Art</h3>
                    <p>Modern glossy liquid masterpieces</p>
                </a>

            </div>
        </div>
    </section>
<div>
        <section class="about-section">
            <h2 class="section-title">About Us</h2>
            <p> ARTISANLY is a premium digital platform that cleanly connects talented independent artisans directly with customers who appreciate and celebrate authentic handmade products. Our core mission is to safeguard, promote, and elevate traditional craftsmanship while sustainably supporting local creative artists globally.</p>
        </section>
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