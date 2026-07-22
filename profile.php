<?php 
include('auth.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];

// Determine which tab is active ('details', 'orders', 'messages', 'sell_product', or 'my_products')
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'details';

// Handle adding a new product by user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product_btn'])) {
    $p_name = trim($_POST['p_name']);
    $p_category = $_POST['p_category'];
    $p_price = floatval($_POST['p_price']);
    $p_desc = trim($_POST['p_desc']);
    
    // File upload logic
    $target_dir = "images/";
    $image_name = basename($_FILES["p_image"]["name"]);
    $target_file = $target_dir . $image_name;
    
    if (move_uploaded_file($_FILES["p_image"]["tmp_name"], $target_file)) {
        $prod_stmt = $conn->prepare("INSERT INTO products (name, category, price, description, image, username) VALUES (?, ?, ?, ?, ?, ?)");
        $prod_stmt->bind_param("ssdsss", $p_name, $p_category, $p_price, $p_desc, $image_name, $username);
        if ($prod_stmt->execute()) {
            header("Location: profile.php?tab=sell_product&success=1");
            exit();
        }
    }
}

// Handle sending a message dynamically to the intended recipient
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_msg_btn'])) {
    $msg_text = trim($_POST['message_content']);
    $receiver = isset($_POST['receiver_username']) ? trim($_POST['receiver_username']) : 'admin';
    
    if (!empty($msg_text)) {
        $msg_stmt = $conn->prepare("INSERT INTO messages (sender, receiver, message_text) VALUES (?, ?, ?)");
        $msg_stmt->bind_param("sss", $username, $receiver, $msg_text);
        $msg_stmt->execute();
        
        // REDIRECT FIX: Keeps the conversation panel locked to the active user thread
        header("Location: profile.php?tab=messages&chat_user=" . urlencode($receiver));
        exit();
    }
}

// Handle Order Cancellation Request by Customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order_btn'])) {
    $order_id = intval($_POST['order_id']);
    
    $cancel_stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND username = ? AND status = 'ordered'");
    $cancel_stmt->bind_param("is", $order_id, $username);
    $cancel_stmt->execute();
    
    header("Location: profile.php?tab=orders&cancelled=1");
    exit();
}

// Handle Order Delivered Notice Request by Customer (Notifying Admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_delivered_btn'])) {
    $order_id = intval($_POST['order_id']);
    
    $delivery_req_stmt = $conn->prepare("UPDATE orders SET status = 'delivery requested' WHERE id = ? AND username = ? AND (status = 'ordered' OR status = 'to ship')");
    $delivery_req_stmt->bind_param("is", $order_id, $username);
    $delivery_req_stmt->execute();
    
    header("Location: profile.php?tab=orders&notified=1");
    exit();
}

// 1. Fetch complete registration data details
$user_stmt = $conn->prepare("SELECT first_name, last_name, email, phone, address FROM users WHERE username = ?");
$user_stmt->bind_param("s", $username);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result && $user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    $first_name = $user_data['first_name'];
    $last_name  = $user_data['last_name'];
    $email      = $user_data['email'];
    $db_phone   = $user_data['phone'];
    $db_address = $user_data['address'];
} else {
    $first_name = $username;
    $last_name  = "";
    $email      = $username . "@example.com";
    $db_phone   = "";
    $db_address = "";
}

// 2. Handle Profile Information Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile_btn'])) {
    $updated_phone = trim($_POST['phone_number']);
    $updated_address = trim($_POST['address_box']);
    
    $update_stmt = $conn->prepare("UPDATE users SET phone = ?, address = ? WHERE username = ?");
    $update_stmt->bind_param("sss", $updated_phone, $updated_address, $username);
    $update_stmt->execute();
    
    $_SESSION['user_phone'] = $updated_phone;
    $_SESSION['user_address'] = $updated_address;
    
    header("Location: profile.php?success=1");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delivery_btn'])) {
    $order_id = intval($_POST['order_id']);
    
    $confirm_stmt = $conn->prepare("UPDATE orders SET status = 'Received' WHERE id = ? AND username = ? AND status = 'delivered'");
    $confirm_stmt->bind_param("is", $order_id, $username);
    $confirm_stmt->execute();
    
    header("Location: profile.php?tab=orders&confirmed=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Artisanly</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="profile-custom.css">
    <style>
        .order-history-list { display: flex; flex-direction: column; gap: 20px; }
        .customer-order-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.02); transition: all 0.2s ease; }
        .customer-order-header { background: #f8fafc; padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #edf2f7; font-size: 0.88rem; color: #4a5568; }
        .customer-order-id { font-weight: 600; color: #1a202c; }
        .status-pill-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; text-transform: capitalize; }
        .badge-ordered { background: #e0e7ff; color: #4338ca; }
        .badge-toship { background: #fef3c7; color: #b45309; }
        .badge-delivered { background: #dcfce7; color: #15803d; }
        .badge-cancelled { background: #fee2e2; color: #b91c1c; }
        .badge-received { background: #e0f2fe; color: #0369a1; }
        .badge-deliveryrequested { background: #fae8ff; color: #a21caf; }
        
        .customer-item-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 20px; border-bottom: 1px solid #f1f5f9; }
        .customer-item-info { display: flex; align-items: center; gap: 12px; }
        .customer-item-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #cbd5e1; }
        .customer-item-title { font-size: 0.92rem; font-weight: 500; color: #334155; }
        .customer-item-qty { font-size: 0.8rem; color: #64748b; }
        .customer-item-price { font-size: 0.9rem; font-weight: 600; color: #334155; }
        .customer-order-footer { padding: 12px 20px; display: flex; justify-content: space-between; align-items: center; background: #fafafa; }
        .customer-grand-total { font-weight: 600; color: #1e293b; font-size: 1rem; }
        .order-actions-group { display: flex; gap: 10px; align-items: center; }
        .btn-cancel-action { background: #dc2626; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; font-size: 0.82rem; font-weight: 500; cursor: pointer; transition: background 0.2s; }
        .btn-cancel-action:hover { background: #b91c1c; }
        .btn-user-delivered { background: #2563eb; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; font-size: 0.82rem; font-weight: 500; cursor: pointer; transition: background 0.2s; }
        .btn-user-delivered:hover { background: #1d4ed8; }
        .btn-confirm-delivery { background: #16a34a; color: #fff; border: none; padding: 6px 14px; border-radius: 4px; font-size: 0.82rem; font-weight: 500; cursor: pointer; transition: background 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .btn-confirm-delivery:hover { background: #166534; }
        .empty-history-placeholder { text-align: center; padding: 40px 20px; color: #666; }
        .empty-history-placeholder i { font-size: 2.5rem; color: #cbd5e1; margin-bottom: 10px; display: block; }

        .orders-filter-tabs { display: flex; border-bottom: 1px solid #e2e8f0; margin-bottom: 25px; gap: 10px; }
        .filter-tab-btn { background: none; border: none; padding: 12px 20px; font-family: 'Poppins', sans-serif; font-size: 0.92rem; font-weight: 500; color: #64748b; cursor: pointer; position: relative; transition: color 0.2s; }
        .filter-tab-btn:hover { color: #1e293b; }
        .filter-tab-btn.active { color: #1e293b; font-weight: 600; }
        .filter-tab-btn.active::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 2px; background-color: #1e293b; }

        /* Chat System Styles */
        .chat-box { border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; height: 450px; background: #fff; }
        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 15px; background: #f8fafc; }
        .chat-bubble { max-width: 70%; padding: 10px 15px; border-radius: 12px; font-size: 0.9rem; line-height: 1.4; position: relative; }
        .chat-bubble.sent { background: #7d4516; color: #fff; align-self: flex-end; border-bottom-right-radius: 2px; }
        .chat-bubble.received { background: #e2e8f0; color: #1e293b; align-self: flex-start; border-bottom-left-radius: 2px; }
        .chat-time { font-size: 0.7rem; display: block; margin-top: 5px; opacity: 0.7; text-align: right; }
        .chat-input-area { padding: 15px; border-top: 1px solid #e2e8f0; background: #fff; }
        .chat-form { display: flex; gap: 10px; }
        .chat-input { flex: 1; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 6px; outline: none; font-family: inherit; font-size: 0.9rem; }
        .chat-send-btn { background: #7d4516; color: #fff; border: none; padding: 0 20px; border-radius: 6px; font-weight: 500; cursor: pointer; }

        /* Product Form Styling */
        .sell-form-group { margin-bottom: 15px; display: flex; flex-direction: column; gap: 5px; }
        .sell-form-group label { font-size: 0.85rem; font-weight: 600; color: #4a5568; }
        .sell-form-input { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 0.9rem; }
        .sell-form-textarea { padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 0.9rem; resize: vertical; }

        /* My Products Styles */
        .products-dashboard-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-top: 20px; }
        .dashboard-prod-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s; }
        .dashboard-prod-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .dashboard-prod-img { width: 100%; height: 160px; object-fit: cover; border-bottom: 1px solid #edf2f7; }
        .dashboard-prod-body { padding: 15px; flex: 1; display: flex; flex-direction: column; }
        .dashboard-prod-cat { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; color: #a0aec0; margin-bottom: 5px; font-weight: 600; }
        .dashboard-prod-title { font-size: 0.95rem; font-weight: 600; color: #2d3748; margin-bottom: 8px; line-height: 1.3; }
        .dashboard-prod-price { font-size: 1.05rem; font-weight: 700; color: #7d4516; margin-top: auto; }
    </style>
</head>
<body class="account-page-body" style="background-color: #F3F3F3;">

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
    
    <div class="breadcrumb-container">
         Home &nbsp;&raquo;&nbsp; <span class="current-page">My Account</span>
    </div>

    <main class="account-dashboard-wrapper">
        <h1 class="page-main-title">My Account</h1>

        <div class="dashboard-grid-layout">
            <aside class="dashboard-sidebar">
                <a href="profile.php?tab=details" class="sidebar-link <?php echo $active_tab === 'details' ? 'active' : ''; ?>"><i class="fa-regular fa-user-circle"></i> My details</a>
                <a href="profile.php?tab=orders" class="sidebar-link <?php echo $active_tab === 'orders' ? 'active' : ''; ?>"><i class="fa-solid fa-box-archive"></i> My orders</a>
                <a href="profile.php?tab=my_products" class="sidebar-link <?php echo $active_tab === 'my_products' ? 'active' : ''; ?>"><i class="fa-solid fa-cubes"></i> My Products</a>
                <a href="profile.php?tab=sell_product" class="sidebar-link <?php echo $active_tab === 'sell_product' ? 'active' : ''; ?>"><i class="fa-solid fa-tags"></i> Sell Product</a>
                <a href="profile.php?tab=messages" class="sidebar-link <?php echo $active_tab === 'messages' ? 'active' : ''; ?>"><i class="fa-regular fa-comments"></i> Messages</a>
            </aside>

            <section class="dashboard-content-main">
                
                <?php if ($active_tab === 'details'): ?>
                <div class="content-white-card">
                    <h2 class="section-card-title">My details</h2>
                    
                    <form action="profile.php" method="POST" class="inner-details-form" onsubmit="enableBeforeSubmit()">
                        <div class="form-section-block">
                            <h3 class="form-block-heading">Personal Information</h3>
                            <hr class="section-divider">
                            
                            <div class="form-columns-split">
                                <div class="info-description-text">
                                    Manage your profile details and checkout shipping configurations below.
                                </div>
                                <div class="inputs-fields-container">
                                    <div class="form-row-twin">
                                        <div class="form-input-group">
                                            <label>FIRST NAME</label>
                                            <input type="text" value="<?php echo htmlspecialchars($first_name); ?>" readonly style="background-color:#f5f5f5; color:#888;">
                                        </div>
                                        <div class="form-input-group">
                                            <label>LAST NAME</label>
                                            <input type="text" value="<?php echo htmlspecialchars($last_name); ?>" readonly style="background-color:#f5f5f5; color:#888;">
                                        </div>
                                    </div>

                                    <div class="form-input-group width-medium">
                                        <label>PHONE NUMBER</label>
                                        <input type="text" name="phone_number" value="<?php echo htmlspecialchars($db_phone); ?>" placeholder="Enter phone number">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section-block">
                            <h3 class="form-block-heading">E-mail address</h3>
                            <hr class="section-divider">
                            <div class="form-columns-split">
                                <div class="inputs-fields-container">
                                    <div class="form-input-group width-medium">
                                        <label>E-MAIL ADDRESS</label>
                                        <input type="email" value="<?php echo htmlspecialchars($email); ?>" readonly style="background-color:#f5f5f5; color:#888;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section-block">
                            <div class="address-header-row">
                                <label style="font-size: 0.8rem; font-weight: 600; color: #666;">FULL SHIPPING ADDRESS</label>
                                <button type="button" class="btn-edit-toggle" onclick="toggleAddressEdit()">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit Address
                                </button>
                            </div>
                            <hr class="section-divider">

                            <div class="form-columns-split">
                                <div class="inputs-fields-container">
                                    <div class="form-input-group">
                                        <textarea id="address_box" name="address_box" rows="4" disabled style="width: 100%; max-width: 500px; padding: 10px; border: 1px solid #dcdcdc; border-radius: 4px; font-family: 'Poppins', sans-serif; font-size: 0.9rem; outline: none; box-sizing: border-box;" placeholder="Click 'Edit Address' to modify your home location details..."><?php echo htmlspecialchars($db_address); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px; display: flex; gap: 15px; align-items: center;">
                            <button type="submit" name="save_profile_btn" class="blue-save-btn">SAVE ALL CHANGES</button>
                            <a class="blue-save-btn" href="auth.php?action=logout" style="background-color: #7d4516; text-decoration: none; text-align: center;">Logout</a>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

                <?php if ($active_tab === 'orders'): ?>
                <div class="content-white-card">
                    <h2 class="section-card-title">My orders</h2>
                    
                    <div class="orders-filter-tabs">
                        <button type="button" class="filter-tab-btn active" onclick="filterOrderStatus('all', this)">All</button>
                        <button type="button" class="filter-tab-btn" onclick="filterOrderStatus('to ship', this)">To Ship</button>
                        <button type="button" class="filter-tab-btn" onclick="filterOrderStatus('ordered', this)">Ordered</button>
                        <button type="button" class="filter-tab-btn" onclick="filterOrderStatus('delivered', this)">Received</button>
                        <button type="button" class="filter-tab-btn" onclick="filterOrderStatus('cancelled', this)">Cancelled</button>
                    </div>

                    <div class="order-history-list" id="profile-orders-list-wrapper">
                        <?php
                        $cust_orders_stmt = $conn->prepare("SELECT * FROM orders WHERE username = ? ORDER BY created_at DESC");
                        $cust_orders_stmt->bind_param("s", $username);
                        $cust_orders_stmt->execute();
                        $orders_log_result = $cust_orders_stmt->get_result();

                        if ($orders_log_result && $orders_log_result->num_rows > 0):
                            while ($order = $orders_log_result->fetch_assoc()):
                        ?>
                            <div class="customer-order-card" data-status="<?php echo htmlspecialchars(strtolower($order['status'])); ?>">
                                <div class="customer-order-header">
                                    <div>
                                        Order <span class="customer-order-id">#<?php echo $order['id']; ?></span> &nbsp;|&nbsp; 
                                        Placed: <strong><?php echo date('M d, Y', strtotime($order['created_at'])); ?></strong>
                                    </div>
                                    <div>
                                        <span class="status-pill-badge badge-<?php echo strtolower(str_replace(' ', '', $order['status'])); ?>">
                                            <?php echo htmlspecialchars($order['status']); ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="customer-items-container">
                                    <?php
                                    $items_stmt = $conn->prepare("SELECT oi.price, oi.quantity, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                    $items_stmt->bind_param("i", $order['id']);
                                    $items_stmt->execute();
                                    $items_res = $items_stmt->get_result();
                                    while ($item = $items_res->fetch_assoc()):
                                    ?>
                                        <div class="customer-item-row">
                                            <div class="customer-item-info">
                                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" class="customer-item-thumb" alt="Product Thumbnail">
                                                <div>
                                                    <div class="customer-item-title"><?php echo htmlspecialchars($item['name']); ?></div>
                                                    <div class="customer-item-qty">Quantity: <?php echo $item['quantity']; ?></div>
                                                </div>
                                            </div>
                                            <div class="customer-item-price">
                                                Rs. <?php echo number_format($item['price']); ?>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>

                                <div class="customer-order-footer">
                                    <div class="customer-grand-total">
                                        Total Paid: Rs. <?php echo number_format($order['total_amount']); ?>
                                    </div>
                                    
                                    <div class="order-actions-group">
                                        <?php if ($order['status'] === 'ordered'): ?>
                                            <form action="profile.php?tab=orders" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <button type="submit" name="cancel_order_btn" class="btn-cancel-action">Cancel Order</button>
                                            </form>
                                            
                                            <form action="profile.php?tab=orders" method="POST" onsubmit="return confirm('Notify admin that you have received this parcel?');" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <button type="submit" name="mark_delivered_btn" class="btn-user-delivered">Mark as Delivered</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if ($order['status'] === 'delivered'): ?>
                                            <form action="profile.php?tab=orders" method="POST" onsubmit="return confirm('Confirm that you have received this parcel? This will notify the administrator.');" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <button type="submit" name="confirm_delivery_btn" class="btn-confirm-delivery"><i class="fa-solid fa-circle-check"></i> Mark as Received</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endwhile; 
                        else: 
                        ?>
                            <div class="empty-history-placeholder">
                                <i class="fa-solid fa-box-open"></i>
                                <p>You haven't placed any orders yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($active_tab === 'my_products'): ?>
                <div class="content-white-card">
                    <h2 class="section-card-title">My Uploaded Products</h2>
                    
                    <div class="products-dashboard-grid">
                        <?php
                        $my_prod_stmt = $conn->prepare("SELECT * FROM products WHERE username = ? ORDER BY id DESC");
                        $my_prod_stmt->bind_param("s", $username);
                        $my_prod_stmt->execute();
                        $my_prod_res = $my_prod_stmt->get_result();

                        if ($my_prod_res && $my_prod_res->num_rows > 0):
                            while ($prod = $my_prod_res->fetch_assoc()):
                        ?>
                            <div class="dashboard-prod-card">
                                <img src="images/<?php echo htmlspecialchars($prod['image']); ?>" class="dashboard-prod-img" alt="Product Image">
                                <div class="dashboard-prod-body">
                                    <span class="dashboard-prod-cat"><?php echo htmlspecialchars($prod['category']); ?></span>
                                    <h3 class="dashboard-prod-title"><?php echo htmlspecialchars($prod['name']); ?></h3>
                                    <div class="dashboard-prod-price">Rs. <?php echo number_format($prod['price']); ?></div>
                                </div>
                            </div>
                        <?php 
                            endwhile; 
                        else: 
                        ?>
                            <div class="empty-history-placeholder" style="grid-column: 1 / -1; width: 100%;">
                                <i class="fa-solid fa-boxes-stacked"></i>
                                <p>You haven't listed any products for sale yet.</p>
                                <a href="profile.php?tab=sell_product" class="blue-save-btn" style="display: inline-block; margin-top: 15px; text-decoration: none;">List a Product Now</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($active_tab === 'sell_product'): ?>
                <div class="content-white-card">
                    <h2 class="section-card-title">List Your Product for Sale</h2>
                    
                    <?php if (isset($_GET['success'])): ?>
                        <div style="background-color: #e6f4ea; color: #137333; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                            <i class="fa-solid fa-circle-check"></i> Product published successfully! It is now live in the store catalog.
                        </div>
                    <?php endif; ?>

                    <form action="profile.php?tab=sell_product" method="POST" enctype="multipart/form-data" style="max-width: 500px;">
                        <div class="sell-form-group">
                            <label>Product Name</label>
                            <input type="text" name="p_name" class="sell-form-input" placeholder="e.g. Resin Coaster" required>
                        </div>
                        <div class="sell-form-group">
                            <label>Category</label>
                            <select name="p_category" class="sell-form-input" required>
                                <option value="Wall Decor">Wall Decor</option>
                                <option value="Lamps">Lamps</option>
                                <option value="Tableware">Tableware</option>
                                <option value="Resin Art">Resin Art</option>
                            </select>
                        </div>
                        <div class="sell-form-group">
                            <label>Price (Rs.)</label>
                            <input type="number" name="p_price" step="0.01" class="sell-form-input" placeholder="e.g. 2500" required>
                        </div>
                        <div class="sell-form-group">
                            <label>Description</label>
                            <textarea name="p_desc" rows="4" class="sell-form-textarea" placeholder="Describe the crafting process or dynamic features..." required></textarea>
                        </div>
                        <div class="sell-form-group">
                            <label>Product Image File</label>
                            <input type="file" name="p_image" accept="image/*" class="sell-form-input" required>
                        </div>
                        <button type="submit" name="add_product_btn" class="blue-save-btn" style="margin-top: 15px; width: 100%;">Publish Product</button>
                    </form>
                </div>
                <?php endif; ?>

               <?php if ($active_tab === 'messages'): ?>
                <div class="content-white-card" style="background: transparent; box-shadow: none; padding: 0;">
                    <h2 class="section-card-title" style="margin-bottom: 20px; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0;">Messages</h2>
                    
                    <div style="display: flex; gap: 20px; align-items: flex-start;">
                        
                        <!-- LEFT PANEL: User List -->
                        <div style="width: 280px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                            <?php
                            // Fetch all distinct users who have sent or received messages with the logged-in user
                            $users_stmt = $conn->prepare("
                                SELECT DISTINCT IF(sender = ?, receiver, sender) AS contact_user 
                                FROM messages 
                                WHERE sender = ? OR receiver = ?
                            ");
                            $users_stmt->bind_param("sss", $username, $username, $username);
                            $users_stmt->execute();
                            $users_res = $users_stmt->get_result();
                            
                            // Track the active user thread via GET parameter
                            $selected_user = isset($_GET['chat_user']) ? trim($_GET['chat_user']) : null;
                            
                            if ($users_res->num_rows > 0):
                                while ($u_row = $users_res->fetch_assoc()):
                                    $c_user = $u_row['contact_user'];
                                    if ($c_user === $username) continue; // Skip displaying self
                                    
                                    $is_active = ($selected_user === $c_user);
                                    $active_style = $is_active ? 'background-color: #fff; border-left: 4px solid #7d4516; font-weight: 600;' : 'background-color: #fff;';
                            ?>
                                <a href="profile.php?tab=messages&chat_user=<?php echo urlencode($c_user); ?>" 
                                   style="display: flex; align-items: center; gap: 12px; padding: 15px 20px; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: #1e293b; font-size: 0.95rem; transition: background 0.2s; <?php echo $active_style; ?>">
                                    <i class="fa-regular fa-user" style="color: #64748b;"></i>
                                    <span><?php echo htmlspecialchars($c_user); ?></span>
                                </a>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <p style="padding: 20px; color: #888; text-align: center; font-size: 0.9rem;">No message history found.</p>
                            <?php endif; ?>
                        </div>

                        <!-- RIGHT PANEL: Chat Thread Box -->
                        <div style="flex: 1; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; display: flex; flex-direction: column; min-height: 450px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                            <?php if ($selected_user): ?>
                                <!-- Active Header Context -->
                                <div style="background: #f8fafc; padding: 15px 20px; border-bottom: 1px solid #e2e8f0; font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-comments" style="color: #7d4516;"></i> Conversation with <?php echo htmlspecialchars($selected_user); ?>
                                </div>

                                <!-- Thread Stream Container -->
                                <div class="chat-messages" id="chatContainer" style="flex: 1; max-height: 320px; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 15px; background: #fafafa;">
                                    <?php
                                    $fetch_msg = $conn->prepare("
                                        SELECT * FROM messages 
                                        WHERE (sender = ? AND receiver = ?) 
                                           OR (sender = ? AND receiver = ?) 
                                        ORDER BY created_at ASC
                                    ");
                                    $fetch_msg->bind_param("ssss", $username, $selected_user, $selected_user, $username);
                                    $fetch_msg->execute();
                                    $msg_result = $fetch_msg->get_result();

                                    if ($msg_result->num_rows > 0):
                                        while ($msg = $msg_result->fetch_assoc()):
                                            $is_sender = ($msg['sender'] === $username) ? 'sent' : 'received';
                                    ?>
                                            <div class="chat-bubble <?php echo $is_sender; ?>">
                                                <strong><?php echo htmlspecialchars($msg['sender']); ?>:</strong><br>
                                                <?php echo htmlspecialchars($msg['message_text']); ?>
                                                <span class="chat-time"><?php echo date('h:i A', strtotime($msg['created_at'])); ?></span>
                                            </div>
                                    <?php 
                                        endwhile;
                                    else: 
                                    ?>
                                        <p style="text-align:center; color:#888; margin-top:20px;">No messages exchanged yet.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Message Form Entry Box -->
                                <div class="chat-input-area">
                                    <form action="profile.php?tab=messages&chat_user=<?php echo urlencode($selected_user); ?>" method="POST" class="chat-form">
                                        <input type="hidden" name="receiver_username" value="<?php echo htmlspecialchars($selected_user); ?>">
                                        <input type="text" name="message_content" class="chat-input" placeholder="Type your message to <?php echo htmlspecialchars($selected_user); ?>..." required autocomplete="off">
                                        <button type="submit" name="send_msg_btn" class="chat-send-btn">Send</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <!-- Fallback Placeholder Layout matching the screenshot -->
                                <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; color: #64748b; text-align: center; font-size: 0.95rem; font-family: 'Poppins', sans-serif;">
                                    Select a customer thread layout link from the left to begin helpdesk interactions.
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
                <script>
                    var chatBox = document.getElementById("chatContainer");
                    if(chatBox) {
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                </script>
                <?php endif; ?>

            </section>
        </div>
    </main>

    <script>
        function toggleAddressEdit() {
            const addressBox = document.getElementById('address_box');
            if (addressBox.disabled) {
                addressBox.disabled = false;
                addressBox.focus();
            } else {
                addressBox.disabled = true;
            }
        }

        function enableBeforeSubmit() {
            document.getElementById('address_box').disabled = false;
        }

        function filterOrderStatus(status, targetElement) {
            const tabs = document.querySelectorAll('.filter-tab-btn');
            tabs.forEach(tab => tab.classList.remove('active'));
            targetElement.classList.add('active');

            const orderCards = document.querySelectorAll('.customer-order-card');
            let visibleCount = 0;

            orderCards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');
                if (status === 'all') {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    if (cardStatus === status) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        }
    </script>
</body>
</html>