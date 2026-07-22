<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARTISANLY - Handicraft</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght=0,400;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background-color: #F3F3F3;">

    <header class="navbar">
        <div class="logo-container">
            <a href="index.php">
                <img src="images/ar.png" alt="Logo" style="height: 40px; width: auto; object-fit: contain; border-radius: 15px;">
            </a>
        </div>
        
        <nav class="nav-links">
            <a href="index.php">Home</a>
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
            <a href="login.php">Login</a>
        </nav>
    </header>

    <main class="main-container">
        <section class="left-panel">
            <div class="hero-text-zone">
                <span class="sub-tag">HANDICRAFT</span>
                <h1 class="main-heading">Showcasing<br>the<span class="accent-color"> Heart</span><br>Behind the Art.</h1>
                
                <div id="toggle-hint-box">
                    <p class="toggle-text" id="toggle-hint">Don't have an account?</p>
                    <button class="action-link-btn" id="action-toggle-btn" onclick="toggleAuthMode()">Create account &rarr;</button>
                </div>
            </div>

            <div class="info-card-bottom" style="background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.4)), url('images/2.png');">
                <div class="info-card-content">
                    <h3>About us</h3>
                    <p>Discover unique, handmade creations directly from global creators. Elevate your living space with timeless authentic craft styles.</p>
                </div>
            </div>
        </section>

        <section class="right-panel-hero" style="background-image: url('images/1.png');">
            
            <div class="auth-card" id="login-card">
                <h2>Login to your account</h2>
                <form action="auth.php" method="POST">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Enter your username">
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="••••••••">
                    </div>

                    <div class="form-options">
                        <label class="checkbox-container">
                            <input type="checkbox" checked>
                            <span class="checkmark"></span> Remember me
                        </label>
                        <a href="#" class="forgot-pass">Forget your password?</a>
                    </div>

                    <button type="submit" class="submit-auth-btn">Login</button>
                </form>
            </div>

            <div class="auth-card hidden" id="signup-card">
                <h2>Create an account</h2>
                <form action="auth.php" method="POST">
                    <input type="hidden" name="action" value="signup">
                    
                    <div class="input-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Choose a unique username">
                    </div>

                    <div style="display: flex; gap: 15px;">
                        <div class="input-group" style="flex: 1;">
                            <label>First Name</label>
                            <input type="text" name="first_name" required placeholder="First Name">
                        </div>
                        <div class="input-group" style="flex: 1;">
                            <label>Last Name</label>
                            <input type="text" name="last_name" required placeholder="Last Name">
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required placeholder="name@example.com">
                    </div>
                      <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="Create a strong password">
                    </div>
                    <div class="input-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" required placeholder="e.g., 03XXXXXXXXX">
                    </div>

                    

                    <button type="submit" class="submit-auth-btn">Sign Up</button>
                </form>
            </div>

        </section>
    </main>

    <div style="min-height: 70vh; margin-top:40px;">
        <footer class="footer">
            <div class="footer-top-copyright">
                &copy; 2026 Artisanly | Showcasing the Heart Behind the Art
            </div>
            <div class="footer-container">
                <div class="footer-col brand-col">
                    <h3>Artisanly</h3>
                    <p>Artisanly is a marketplace dedicated to promoting talented artisans and showcasing handmade creations including embroidery, resin art, paintings, and home décor items.</p>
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

    <script>
        const loginCard = document.getElementById('login-card');
        const signupCard = document.getElementById('signup-card');
        const toggleHint = document.getElementById('toggle-hint');
        const actionToggleBtn = document.getElementById('action-toggle-btn');

        function toggleAuthMode() {
            if(loginCard.classList.contains('hidden')) {
                showLogin();
            } else {
                showSignup();
            }
        }

        function showSignup() {
            loginCard.classList.add('hidden');
            signupCard.classList.remove('hidden');
            toggleHint.textContent = "Already have an account?";
            actionToggleBtn.innerHTML = "Log in to account &rarr;";
        }

        function showLogin() {
            signupCard.classList.add('hidden');
            loginCard.classList.remove('hidden');
            toggleHint.textContent = "Don't have an account?";
            actionToggleBtn.innerHTML = "Create account &rarr;";
        }
    </script>
</body>
</html>