<?php 
// 1. Include authentication and database connections
include('auth.php'); 
include('db.php');

// Security Check: If the user is not logged in, redirect them immediately to login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Handle Ajax/Post actions for quantity updates or item removal
// Handle POST actions for quantity updates or item removal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $p_id = intval($_POST['product_id']);
    
    if ($_POST['action'] === 'update') {
        $qty = intval($_POST['quantity']);
        if ($qty > 0) {
            $_SESSION['cart'][$p_id] = $qty;
        } else {
            unset($_SESSION['cart'][$p_id]);
        }
    } elseif ($_POST['action'] === 'remove') {
        unset($_SESSION['cart'][$p_id]);
    }
    
    // Dynamically redirect back to checkout if they updated it from there
    if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'checkout.php') !== false) {
        header("Location: checkout.php");
    } else {
        header("Location: cart.php");
    }
    exit();
}

// 2. Gather active items inside the cart
$cart_items = [];
$subtotal = 0.00;
$total_items_count = 0;

if (!empty($_SESSION['cart'])) {
    // Generate placeholder IDs string safely
    $ids = array_keys($_SESSION['cart']);
    $id_string = implode(',', array_map('intval', $ids));
    
    $query = "SELECT * FROM products WHERE id IN ($id_string)";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $p_id = $row['id'];
            $qty = $_SESSION['cart'][$p_id];
            $item_total = $row['price'] * $qty;
            
            $subtotal += $item_total;
            $total_items_count += $qty;
            
            $row['quantity'] = $qty;
            $row['total_price'] = $item_total;
            $cart_items[] = $row;
        }
    }
}

// Shipping configuration matching the image default
$shipping_cost = ($total_items_count > 0) ? 5.00 : 0.00; 
$grand_total = $subtotal + $shipping_cost;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - ARTISANLY</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

    <div class="cart-master-container">
        <div class="cart-window-card">
            
            <div class="cart-main-panel">
                <div class="panel-header">
                    <h1 class="panel-title">Shopping Cart</h1>
                    <span class="panel-counter"><?php echo $total_items_count; ?> Items</span>
                </div>

                <div class="cart-table-headings">
                    <div class="col-details">Product Details</div>
                    <div class="col-qty">Quantity</div>
                    <div class="col-price">Price</div>
                    <div class="col-total">Total</div>
                </div>

                <div class="cart-items-list">
                    <?php if (empty($cart_items)): ?>
                        <div class="empty-cart-msg">Your shopping cart is currently empty.</div>
                    <?php else: ?>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item-row">
                                <div class="col-details item-meta-box">
                                    <div class="item-img-frame">
                                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    </div>
                                    <div class="item-text-info">
                                        <h3 class="item-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <span class="item-category-tag"><?php echo htmlspecialchars($item['category']); ?></span>
                                        <form action="cart.php" method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                            <input type="hidden" name="action" value="remove">
                                            <button type="submit" class="item-remove-btn">Remove</button>
                                        </form>
                                    </div>
                                </div>

                                <div class="col-qty item-qty-controls">
                                    <form action="cart.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] - 1; ?>">
                                        <button type="submit" class="qty-node">&minus;</button>
                                    </form>
                                    
                                    <input type="text" class="qty-display-field" value="<?php echo $item['quantity']; ?>" readonly>
                                    
                                    <form action="cart.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                                        <button type="submit" class="qty-node">&plus;</button>
                                    </form>
                                </div>

                                <div class="col-price item-unit-price">
                                    Rs. <?php echo number_format($item['price'], 2); ?>
                                </div>
                                <div class="col-total item-accumulated-price">
                                    Rs. <?php echo number_format($item['total_price'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <a href="product.php" class="back-shopping-link">&larr; Continue Shopping</a>
            </div>

            <div class="cart-summary-sidebar">
                <h2 class="summary-title">Order Summary</h2>
                
                <div class="summary-row-item spacing-top">
                    <span class="lbl-upper">Items <?php echo $total_items_count; ?></span>
                    <span class="val-bold">Rs. <?php echo number_format($subtotal, 2); ?></span>
                </div>

                <div class="summary-input-block">
                    <label class="lbl-upper">Shipping</label>
                    <select class="summary-select-element">
                        <option value="5.00">Standard Delivery - Rs. 200.00</option>
                        <option value="15.00">Express Delivery - Rs. 350.00</option>
                    </select>
                </div>

                <div class="summary-input-block">
                    <label class="lbl-upper">Promo Code</label>
                    <input type="text" class="summary-text-input" placeholder="Enter your code">
                    <button type="button" class="promo-apply-btn">Apply</button>
                </div>

                <div class="summary-total-footer">
                    <div class="summary-row-item final-cost-row">
                        <span class="lbl-upper">Total Cost</span>
                        <span class="val-bold">Rs. <?php echo number_format($grand_total, 2); ?></span>
                    </div>

                    <a href="checkout.php"><button type="button" class="checkout-submit-btn">Checkout</button></a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>