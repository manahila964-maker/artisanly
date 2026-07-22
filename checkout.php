<?php 
// 1. Include global session tracking and database auth connections
include('auth.php'); 

// Security Check: Ensure a user session is active
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Check if the variables are empty in the session; if so, attempt to load them from the database
if (empty($_SESSION['user_phone']) || empty($_SESSION['user_address'])) {
    $user_stmt = $conn->prepare("SELECT phone, address FROM users WHERE username = ?");
    $user_stmt->bind_param("s", $username);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();

    if ($user_result && $user_result->num_rows > 0) {
        $user_data = $user_result->fetch_assoc();
        
        if (empty($_SESSION['user_phone']) && !empty($user_data['phone'])) {
            $_SESSION['user_phone'] = $user_data['phone'];
        }
        if (empty($_SESSION['user_address']) && !empty($user_data['address'])) {
            $_SESSION['user_address'] = $user_data['address'];
        }
    }
}

if (!isset($_SESSION['user_phone'])) { $_SESSION['user_phone'] = ""; }
if (!isset($_SESSION['user_address'])) { $_SESSION['user_address'] = ""; }

// Handle Address Submission Updates
$is_editing = isset($_GET['edit_address']) && $_GET['edit_address'] == '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_address_btn'])) {
    $updated_phone = trim($_POST['phone_input']);
    $updated_address = trim($_POST['address_input']);

    $_SESSION['user_phone'] = $updated_phone;
    $_SESSION['user_address'] = $updated_address;
    
    $update_stmt = $conn->prepare("UPDATE users SET phone = ?, address = ? WHERE username = ?");
    $update_stmt->bind_param("sss", $updated_phone, $updated_address, $username);
    $update_stmt->execute();

    header("Location: checkout.php");
    exit();
}

// Handle Delivery Mode Preferences (Persisted across session refreshes)
if (!isset($_SESSION['shipping_type'])) {
    $_SESSION['shipping_type'] = 'delivery'; // Default mode
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_shipping_type'])) {
    $_SESSION['shipping_type'] = $_POST['shipping_method'] === 'pickup' ? 'pickup' : 'delivery';
    header("Location: checkout.php");
    exit();
}

// 2. Identify the item for checkout
$checkout_items = [];
$subtotal = 0.00;
$total_items_count = 0;

if (!empty($_SESSION['cart'])) {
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
            $checkout_items[] = $row;
        }
    }
} else {
    header("Location: product.php");
    exit();
}

// Dynamically scale rates based on your choice
$delivery_fee = 0.00;
if ($total_items_count > 0) {
    $delivery_fee = ($_SESSION['shipping_type'] === 'pickup') ? 90.00 : 220.00;
}
$platform_fee = ($total_items_count > 0) ? 10.00 : 0.00;
$grand_total = $subtotal + $delivery_fee + $platform_fee;

$has_valid_shipping = !empty($_SESSION['user_phone']) && !empty($_SESSION['user_address']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Artisanly</title>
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

    <main class="checkout-grid-layout">
        <div class="checkout-left-pane">
            
            <div class="billing-info-card">
                <div class="card-section-header">
                    <span>Shipping & Billing</span>
                    <?php if (!$is_editing && !empty($_SESSION['user_address'])): ?>
                        <a href="checkout.php?edit_address=1" class="edit-action-link">EDIT</a>
                    <?php endif; ?>
                </div>

                <?php if ($is_editing || empty($_SESSION['user_address'])): ?>
                    <form action="checkout.php" method="POST" class="inline-edit-form">
                        <p class="form-instruction-heading">
                            <?php echo empty($_SESSION['user_address']) ? 'Add Shipping Information' : 'Modify Delivery Destination'; ?>
                        </p>
                        <div class="form-control-row">
                            <label for="phone_input">Contact Phone Number:</label>
                            <input type="text" id="phone_input" name="phone_input" value="<?php echo htmlspecialchars($_SESSION['user_phone']); ?>" required placeholder="e.g., 03XXXXXXXXX">
                        </div>
                        <div class="form-control-row">
                            <label for="address_input">Full Physical Delivery Address:</label>
                            <textarea id="address_input" name="address_input" rows="3" required placeholder="Street address, City..."><?php echo htmlspecialchars($_SESSION['user_address']); ?></textarea>
                        </div>
                        <div class="form-actions-row">
                            <button type="submit" name="save_address_btn" class="save-address-action-btn">Save Changes</button>
                            <?php if (!empty($_SESSION['user_address'])): ?>
                                <a href="checkout.php" class="cancel-editing-link">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="address-details-body">
                        <p class="recipient-identity"><?php echo htmlspecialchars($username); ?> 
                            <span class="phone-mock"><?php echo htmlspecialchars($_SESSION['user_phone']); ?></span>
                        </p>
                        <p class="address-paragraph">
                            <span class="address-badge-home"><?php echo strtoupper($_SESSION['shipping_type']); ?></span> 
                            <?php echo htmlspecialchars($_SESSION['user_address']); ?>
                        </p>
                    </div>
                <?php endif; ?>

                <div class="parcel-collection-notice" id="notice-clickable-banner" onclick="openShippingSelector()">
                    <i class="fa-solid fa-circle-info"></i> 
                    <span>Pickup or Delivery</span> 
                    <i class="fa-solid fa-chevron-right arrow-end" id="sliding-arrow-indicator"></i>
                </div>

                <div class="shipping-selection-drawer" id="shipping-method-drawer">
                    <form action="checkout.php" method="POST" id="shipping-method-form">
                        <input type="hidden" name="update_shipping_type" value="1">
                        <p class="drawer-title-heading">Select Fulfillment Method</p>
                        
                        <div class="drawer-options-grid">
                            <label class="drawer-option-card <?php echo ($_SESSION['shipping_type'] === 'delivery') ? 'selected-card' : ''; ?>">
                                <input type="radio" name="shipping_method" value="delivery" <?php echo ($_SESSION['shipping_type'] === 'delivery') ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <div class="option-card-content">
                                    <i class="fa-solid fa-truck"></i>
                                    <div>
                                        <strong>Standard Delivery</strong>
                                        <p>Directly to your door (Rs. 220)</p>
                                    </div>
                                </div>
                            </label>

                            <label class="drawer-option-card <?php echo ($_SESSION['shipping_type'] === 'pickup') ? 'selected-card' : ''; ?>">
                                <input type="radio" name="shipping_method" value="pickup" <?php echo ($_SESSION['shipping_type'] === 'pickup') ? 'checked' : ''; ?> onchange="this.form.submit()">
                                <div class="option-card-content">
                                    <i class="fa-solid fa-store"></i>
                                    <div>
                                        <strong>Pickup Station</strong>
                                        <p>Collect nearby (Rs. 90)</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </form>
                </div>
            </div>

            <div class="package-manifest-card">
                <div class="manifest-header">
                    <span>Package 1 of 1</span>
                    <span class="shipped-by-tag">Shipped by <strong>Artisanly</strong></span>
                </div>
                <div class="delivery-options-container">
                    <p class="options-title-label">Fulfillment Method Selected</p>
                    <div class="delivery-checkbox-tile active">
                        <div class="tile-check-row">
                            <i class="fa-solid fa-circle-check check-icon"></i>
                            <span class="tile-price-rate">Rs. <?php echo number_format($delivery_fee); ?></span>
                        </div>
                        <p class="tile-class-type"><?php echo ($_SESSION['shipping_type'] === 'pickup') ? 'Self-Pickup Station' : 'Standard Home Delivery'; ?></p>
                    </div>
                </div>

                <div class="manifest-items-list">
                    <?php foreach ($checkout_items as $item): ?>
                        <div class="manifest-item-row">
                            <div class="item-visual-thumbnail">
                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </div>
                            <div class="item-descriptive-body">
                                <h3 class="manifest-item-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p class="manifest-item-subtext">Category: <?php echo htmlspecialchars($item['category']); ?></p>
                            </div>
                            <div class="item-pricing-matrix">
                                <span class="current-price-tag">Rs. <?php echo number_format($item['price']); ?></span>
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
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="checkout-right-pane">
           <div class="order-summary-card">
                <h2 class="summary-box-main-title">Order Summary</h2>
                <div class="summary-line-item">
                    <span class="item-property-label">Items Total (<?php echo $total_items_count; ?> items)</span>
                    <span class="item-monetary-value">Rs. <?php echo number_format($subtotal); ?></span>
                </div>
                <div class="summary-line-item">
                    <span class="item-property-label">Fulfillment Fee</span>
                    <span class="item-monetary-value">Rs. <?php echo number_format($delivery_fee); ?></span>
                </div>
                <div class="summary-line-item">
                    <span class="item-property-label">Platform Fee <i class="fa-regular fa-circle-question label-icon"></i></span>
                    <span class="item-monetary-value">Rs. <?php echo number_format($platform_fee); ?></span>
                </div>
                <hr class="summary-divider-line">
                <div class="summary-line-item final-total-row">
                    <span class="item-property-label font-bold">Total:</span>
                    <div class="total-aggregation-block">
                        <span class="grand-total-amount">Rs. <?php echo number_format($grand_total); ?></span>
                    </div>
                </div>
<?php if ($has_valid_shipping): ?>
    <!-- Active State: Directs to payment processing cleanly -->
    <button type="button" class="checkout-proceed-submit-btn" onclick="window.location.href='payment.php?process_payment=1'">Proceed to Pay</button>
<?php else: ?>
    <!-- Locked State: Shows notice if delivery information isn't set -->
    <div class="checkout-restriction-warning" style="background-color: #fce8e6; color: #c5221f; padding: 12px; border-radius: 8px; text-align: center; margin-top: 15px; font-size: 0.9rem; margin-bottom: 10px;">
        <i class="fa-solid fa-lock"></i> Checkout Locked: Save address above to unlock checkout features.
    </div>
<!-- Locate this button in your checkout right pane and add an id/onclick attribute -->
 <?php endif; ?> 
            </div>
        </div>
    </main>

    <script>
        function openShippingSelector() {
            const drawer = document.getElementById('shipping-method-drawer');
            const arrow = document.getElementById('sliding-arrow-indicator');
            
            if (drawer.classList.contains('open-drawer')) {
                drawer.classList.remove('open-drawer');
                arrow.style.transform = 'rotate(0deg)';
            } else {
                drawer.classList.add('open-drawer');
                arrow.style.transform = 'rotate(90deg)';
            }
        }
    </script>
</body>
</html>