<?php 
// 1. Get current category from URL parameter
$category = isset($_GET['category']) ? $_GET['category'] : '';

// 2. Include database authentication/connection setup
include('auth.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARTISANLY - Authentic Global Crafts</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght=0,400;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            <a href="index.php">Home</a>
            <a href="product.php">Products</a>
            <div class="dropdown">
                <a href="#" class="dropdown-toggle <?php echo $category != '' ? 'active' : ''; ?>">Categories <i class="fa-solid fa-chevron-down"></i></a>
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

    

    <div class="products-wrapper">
        <div class="products-inner-box">
            
            <h2 class="page-title">
                <?php echo $category ? htmlspecialchars($category) : "All Collection"; ?>
                <?php if(!empty($category)): ?>
                    <a href="product.php" class="clear-filter-btn">Show All <i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </h2>
            
            <div class="products-grid">
                <?php
                // Build the query cleanly based on category selection
                if (!empty($category)) {
                    $sql = "SELECT * FROM products WHERE category = '" . $conn->real_escape_string($category) . "' ORDER BY id DESC";
                } else {
                    $sql = "SELECT * FROM products ORDER BY id DESC";
                }
                
                $result = $conn->query($sql);
                
                // If records exist in your database, loop through and display them dynamically
                if($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        ?>
                        <a href="product-details.php?id=<?php echo $row['id']; ?>" class="product-item">
                            <div class="product-image-box">
                                <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            </div>
                            <div class="product-info-footer">
                                <h3 class="product-display-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                            </div>
                        </a>
                        <?php
                    }
                } else {
                    // Empty state warning if no records match your query
                    echo "<div class='no-products-alert'>
                            <i class='fa-regular fa-folder-open'></i>
                            <p>No items found in the database for '" . htmlspecialchars($category ? $category : "All Collection") . "'.</p>
                          </div>";
                }
                ?>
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