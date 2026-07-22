<?php 
// 1. Include your existing database connection setup
include('auth.php'); 

// Initialize a variable to store the alert status message
$message = "";
$error_message = ""; // Variable to store errors

// Ensure a user session is active for tracking profile data
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];

// Define variables for processing post requests safely 
$p_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
if ($qty < 1) { $qty = 1; }

// Initialize session cart array if it doesn't exist yet
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// --- Add to Cart Backend Logic ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (isset($_SESSION['cart'][$p_id])) {
        $_SESSION['cart'][$p_id] += $qty;
    } else {
        $_SESSION['cart'][$p_id] = $qty;
    }
    $message = "Added to cart successfully!";
}

// --- Buy Now Backend Logic with Profile Address Validation ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_now'])) {
    
    // Check user's database entry for a valid profile phone and address
    $check_stmt = $conn->prepare("SELECT phone, address FROM users WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $profile_result = $check_stmt->get_result();
    
    $has_profile_info = false;
    if ($profile_result && $profile_result->num_rows > 0) {
        $user_row = $profile_result->fetch_assoc();
        if (!empty($user_row['phone']) && !empty($user_row['address'])) {
            $has_profile_info = true;
            // Update session tracking variables to save resources later
            $_SESSION['user_phone'] = $user_row['phone'];
            $_SESSION['user_address'] = $user_row['address'];
        }
    }

    if ($has_profile_info) {
        // Add to cart and proceed cleanly to checkout
        if (isset($_SESSION['cart'][$p_id])) {
            $_SESSION['cart'][$p_id] += $qty;
        } else {
            $_SESSION['cart'][$p_id] = $qty;
        }
        header("Location: checkout.php");
        exit();
    } else {
        // BLOCK ORDER: Generate error message to display notice
        $error_message = "Unable to process order. Please update your phone number and address in your profile before checking out.";
    }
}

// 2. Safely grab the product ID from the URL link
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header("Location: product.php");
    exit();
}

// 3. Fetch data matching the specific product ID
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    header("Location: product.php");
    exit();
}

// --- Send Message Backend Logic ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_msg'])) {
    $msg_text = trim($_POST['message_text']);
    $receiver = $product['username']; // Dynamic uploader (admin or other customer)[cite: 3]

    if (empty($msg_text)) {
        $error_message = "Message text cannot be empty.";
    } elseif ($username === $receiver) {
        $error_message = "You cannot send a message to yourself for your own product."; //[cite: 3]
    } else {
        $msg_stmt = $conn->prepare("INSERT INTO messages (sender, receiver, message_text) VALUES (?, ?, ?)");
        $msg_stmt->bind_param("sss", $username, $receiver, $msg_text);
        if ($msg_stmt->execute()) {
            $message = "Message sent successfully to " . htmlspecialchars($receiver) . "!";
        } else {
            $error_message = "Failed to send message. Please try again.";
        }
        $msg_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Artisanly</title>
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

    <main class="details-main-bg">
        <div class="product-card-container">
            
            <div class="product-image-side">
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <div class="product-info-side">
                
                <?php if (!empty($message)): ?>
                    <div class="cart-success-alert" style="background-color: #e6f4ea; color: #137333; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_message)): ?>
                    <div class="cart-error-alert" style="background-color: #ffffff; color: #c5221f; padding: 12px; border-radius: 8px; margin-bottom: 15px; border-left: 5px solid #c5221f;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <h1 class="details-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="details-category">Category: <span><?php echo htmlspecialchars(strtolower($product['category'])); ?></span></p>
                <p class="details-uploader" style="font-size: 0.95rem; color: #666; margin-bottom: 10px;">Uploaded by: <strong style="color: #333;"><?php echo htmlspecialchars($product['username']); ?></strong></p>
                <div class="details-price">Rs. <?php echo number_format($product['price']); ?></div>
                <p class="details-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <form action="product-details.php?id=<?php echo $product['id']; ?>" method="POST" class="details-form">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="quantity-section">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1">
                    </div>
                    <div class="button-section">
                        <button type="submit" name="add_to_cart" class="btn-action btn-add-cart">Add to Cart</button>
                        <button type="submit" name="buy_now" class="btn-action btn-buy-now">Buy Now</button>
                    </div>
                </form>

                <!-- --- Message Uploader Form Block --- -->
                <?php if ($username !== $product['username']): ?>
                    <div class="message-seller-section" style="margin-top: 30px; border-top: 1px solid #ddd; padding-top: 20px;">
                        <h3 style="font-family: 'Poppins', sans-serif; font-size: 1.1rem; margin-bottom: 10px; color: #333;">
                            <i class="fa-regular fa-comment-dots"></i> Ask the Seller about this item
                        </h3>
                        <form action="product-details.php?id=<?php echo $product['id']; ?>" method="POST">
                            <textarea name="message_text" placeholder="Type your message here..." required style="width: 100%; min-height: 80px; padding: 10px; font-family: 'Poppins', sans-serif; border: 1px solid #ccc; border-radius: 6px; resize: vertical; box-sizing: border-box; margin-bottom: 10px;"></textarea>
                            <button type="submit" name="send_msg" style="background-color: #7d4516; color: #fff; border: none; padding: 10px 20px; font-family: 'Poppins', sans-serif; font-size: 0.9rem; border-radius: 6px; cursor: pointer; transition: background 0.2s;">
                                Send Message
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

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
</body>
</html>