<?php 
// Include database and authentication structures
include('auth.php'); 

// Security Guard: Check for active session tracking
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Calculate runtime card session totals matching checkout.php parameters
$subtotal = 0.00;
$total_items_count = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $id_string = implode(',', array_map('intval', $ids));
    
    $query = "SELECT * FROM products WHERE id IN ($id_string)";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $qty = $_SESSION['cart'][$row['id']];
            $subtotal += ($row['price'] * $qty);
            $total_items_count += $qty;
        }
    }
} else {
    header("Location: product.php");
    exit();
}

// Check fulfillment type variables
$delivery_fee = 0.00;
if ($total_items_count > 0) {
    $delivery_fee = (isset($_SESSION['shipping_type']) && $_SESSION['shipping_type'] === 'pickup') ? 90.00 : 220.00;
}
$platform_fee = ($total_items_count > 0) ? 10.00 : 0.00;

// Base Checkout Total
$base_total = $subtotal + $delivery_fee + $platform_fee;

// Calculate Cash On Delivery Fee (7% capped at Rs.100 max)
$cod_fee = round($base_total * 0.07);
if ($cod_fee > 100) {
    $cod_fee = 100;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Payment Method</title>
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

    <div class="promo-banner-container">
        <div class="promo-banner">
        </div>
    </div>

    <div class="payment-container">
        <h2 class="page-tile">Select Payment Method</h2>
        
        <div class="payment-layout">
            <div class="payment-left">
               <div class="payment-tabs">
                    <div class="tab-item" data-target="easypaisa">
                        <i class="fa-solid fa-wallet tab-icon-green"></i>
                        <span>Easypaisa</span>
                    </div>
                    
                    <div class="tab-item" data-target="jazzcash">
                        <i class="fa-solid fa-mobile-screen-button tab-icon-red"></i>
                        <span>JazzCash</span>
                    </div>

                    <div class="tab-item" data-target="card">
                        <i class="fa-solid fa-credit-card tab-icon-blue"></i>
                        <span>Credit/Debit Card<br><small>Credit/Debit Card</small></span>
                    </div>
                    <div class="tab-item" data-target="hbl">
                        <span class="hbl-text">HBL</span>
                        <span>HBL Bank Account</span>
                    </div>
                    <div class="tab-item" data-target="cod">
                        <i class="fa-solid fa-money-bill-wave tab-icon-blue"></i>
                        <span>Cash on Delivery<br><small>Cash on Delivery</small></span>
                    </div>
                    <div class="tab-item disabled">
                        <i class="fa-solid fa-calendar-minus tab-icon-gray"></i>
                        <span>Instalment<br><small>Installment</small></span>
                    </div>
                </div>

                <div class="payment-details-panel">
                    
                    <div id="panel-placeholder" class="payment-panel-content active">
                        <div class="empty-payment-view">
                        </div>
                    </div>
                    
                    <div id="panel-easypaisa" class="payment-panel-content">
                        <p class="instruction-text">Experience easy payments – save your Easypaisa account as default method to pay!<br>Please ensure your Easypaisa account is Active and has sufficient balance.</p>
                        <p class="instruction-bold">To confirm your payment after providing OTP:</p>
                        <ul class="panel-custom-list">
                            <li><strong>USSD prompt for Telenor Customers Only</strong><br>• Unlock your phone and enter 5 digit PIN in the prompt to pay</li>
                        </ul>
                        <p class="or-separator">OR</p>
                        <ul class="panel-custom-list">
                            <li><strong>Approve Payment in your Easypaisa App (Telenor and Other Networks)</strong><br>• Login to Easypaisa App and tap on payment notification to approve<br>• If you miss the notification, go to My Approvals in side menu to confirm</li>
                        </ul>
                        <form action="place_order.php" method="POST" class="payment-form-block">
                            <input type="hidden" name="method" value="easypaisa">
                            <div class="input-element-wrap">
                                <label>Easypaisa Account Number</label>
                                <input type="text" name="easypaisa_num" placeholder="e.g. 03451234567" required>
                            </div>
                            <button type="submit" class="payment-action-orange-btn">Pay Now</button>
                        </form>
                    </div>

                    <div id="panel-jazzcash" class="payment-panel-content">
                        <ul class="panel-custom-list no-bullets">
                            <li><i class="fa-solid fa-1 numeric-badge"></i> <strong>FOR JAZZ/WARID</strong><br>&nbsp;&nbsp;&nbsp;Unlock your phone and you will receive a MPIN Input Prompt</li>
                            <li style="margin-top: 15px;"><i class="fa-solid fa-2 numeric-badge"></i> <strong>FOR OTHER NETWORKS</strong><br>&nbsp;&nbsp;&nbsp;Log-in to your JazzCash App and enter your MPIN</li>
                        </ul>
                        <p class="instruction-text" style="margin-top: 20px;">Note: Ensure your JazzCash account is Active and has sufficient balance.</p>
                        <form action="place_order.php" method="POST" class="payment-form-block">
                            <input type="hidden" name="method" value="jazzcash">
                            <div class="input-element-wrap">
                                <label>JazzCash Account Number</label>
                                <input type="text" name="jazzcash_num" placeholder="e.g. 03001234567" required>
                            </div>
                            <label class="custom-checkbox-container">
                                <input type="checkbox" checked>
                                <span class="checkmark"></span>
                                <span class="checkbox-label-text">We will save this account for your convenience. If required, you can remove the account in the "Payment Options" section in the "Account" Menu.</span>
                            </label>
                            <button type="submit" class="payment-action-orange-btn">Pay Now</button>
                        </form>
                    </div>

                    <div id="panel-card" class="payment-panel-content">
                        <div class="card-logo-brands">
                            <img src="https://img.icons8.com/color/48/000000/mastercard.png" alt="Mastercard">
                            <img src="https://img.icons8.com/color/48/000000/visa.png" alt="Visa">
                            <img src="https://img.icons8.com/color/48/000000/unionpay.png" alt="UnionPay">
                        </div>
                        <form action="place_order.php" method="POST" class="payment-form-block">
                            <input type="hidden" name="method" value="card">
                            <div class="input-element-wrap">
                                <label class="required-field">Card number</label>
                                <input type="text" placeholder="Card number" required>
                            </div>
                            <div class="input-element-wrap">
                                <label class="required-field">Name on card</label>
                                <input type="text" placeholder="Name on card" required>
                            </div>
                            <div class="input-grid-flex-row">
                                <div class="input-element-wrap">
                                    <label class="required-field">Expiry date</label>
                                    <input type="text" placeholder="MM/YY" required>
                                </div>
                                <div class="input-element-wrap">
                                    <label class="required-field">CVV <i class="fa-regular fa-circle-question info-gray-icon"></i></label>
                                    <input type="password" placeholder="CVV" maxlength="4" required>
                                </div>
                            </div>
                            <label class="custom-checkbox-container">
                                <input type="checkbox" checked>
                                <span class="checkmark"></span>
                                <span class="checkbox-label-text"><strong>Save Card</strong><br>We will save this card for your convenience. If required, you can remove the card in the "Payment Options" section in the "Account" menu.</span>
                            </label>
                            <button type="submit" class="payment-action-orange-btn">Pay Now</button>
                        </form>
                    </div>

                    <div id="panel-hbl" class="payment-panel-content">
                        <form action="place_order.php" method="POST" class="payment-form-block">
                            <input type="hidden" name="method" value="hbl">
                            <div class="input-element-wrap">
                                <label>HBL Account Number</label>
                                <input type="text" placeholder="HBL Account Number" required>
                            </div>
                            <div class="input-element-wrap">
                                <label>CNIC NO.</label>
                                <input type="text" placeholder="CNIC Number" required>
                            </div>
                            <button type="submit" class="payment-action-orange-btn">Pay Now</button>
                        </form>
                    </div>

                    <div id="panel-cod" class="payment-panel-content">
                        <ul class="info-list">
                            <li>You may pay in cash upon receiving your parcel.</li>
                            <li>Cash Payment Fee (7%), with a maximum cap of Rs.100 applies only to Cash on Delivery payment method. There is no extra fee when using other payment methods.</li>
                            <li>In case you have opted for cash on delivery (doorstep or collection point), you are requested keep the exact change amount required for the payment.</li>
                            <li>Before agreeing to receive the parcel, check if your delivery status has been updated to 'Out for Delivery' on Daraz App.</li>
                            <li>Before receiving, confirm that the airway bill shows that the parcel is from Daraz.</li>
                            <li>Before you make your payment, confirm your order number, sender information, and tracking number on the parcel.</li>
                        </ul>
                        <form action="place_order.php" method="POST">
                            <input type="hidden" name="method" value="cod">
                            <button type="submit" class="confirm-order-btn">Confirm Order</button>
                        </form>
                    </div>

                </div>
            </div>

            <div class="payment-right">
                <div class="order-summary-box">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span id="summary-subtotal-label">Subtotal (<?php echo $total_items_count; ?> items and shipping included)</span>
                        <span>Rs. <?php echo number_format($base_total); ?></span>
                    </div>
                    <div class="summary-row" id="cod-fee-summary-row" style="display: none;">
                        <span>Cash Payment Fee(7%)</span>
                        <span>Rs. <?php echo number_format($cod_fee); ?></span>
                    </div>
                    <div class="summary-total-row">
                        <span>Total Amount</span>
                        <span class="grand-total-text" id="grand-total-display-value">Rs. <?php echo number_format($base_total); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tabs = document.querySelectorAll('.payment-tabs .tab-item:not(.disabled)');
            const panels = document.querySelectorAll('.payment-panel-content');
            const codRow = document.getElementById('cod-fee-summary-row');
            const totalDisplay = document.getElementById('grand-total-display-value');

            const baseCheckoutAmount = <?php echo $base_total; ?>;
            const codFeeAmount = <?php echo $cod_fee; ?>;

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active styles from all tabs and add to the selected one
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    // Hide placeholder and all other panel contents
                    panels.forEach(panel => panel.classList.remove('active'));
                    
                    const target = this.getAttribute('data-target');
                    document.getElementById('panel-' + target).classList.add('active');

                    // Adjust pricing breakdown dynamically
                    if (target === 'cod') {
                        codRow.style.display = 'flex';
                        totalDisplay.textContent = 'Rs. ' + (baseCheckoutAmount + codFeeAmount).toLocaleString();
                    } else {
                        codRow.style.display = 'none';
                        totalDisplay.textContent = 'Rs. ' + baseCheckoutAmount.toLocaleString();
                    }
                });
            });
        });
    </script>
</body>
</html>