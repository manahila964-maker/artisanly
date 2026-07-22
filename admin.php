<?php
// Start the session directly to manage admin access control
session_start(); // Ensure session is active
include('auth.php'); // Uses your database connection directly

// 1. HANDLE ADMIN LOGOUT
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Unset the specific admin login session variable
    unset($_SESSION['admin_logged_in']);
    
    // Optional: Destroy the entire session if no other user data is needed
    // session_destroy(); 

    // Redirect to the admin login page and stop script execution
    header("Location: admin.php");
    exit();
}
// HANDLE ADMIN ORDER STATUS UPDATE REQUEST
// Handle Order Delivered Notice Request by Customer (Notifying Admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_delivered_btn'])) {
    $order_id = intval($_POST['order_id']);
    
    // Changed status from 'delivery requested' to 'delivered'
    $delivery_req_stmt = $conn->prepare("UPDATE orders SET status = 'delivered' WHERE id = ? AND username = ? AND (status = 'ordered' OR status = 'to ship')");
    $delivery_req_stmt->bind_param("is", $order_id, $username);
    $delivery_req_stmt->execute();
    
    header("Location: profile.php?tab=orders&notified=1");
    exit();
}
// 2. HANDLE AJAX STATUS UPDATE REQUESTS
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status_ajax'])) {
    $product_id = intval($_POST['product_id']);
    $new_status = trim($_POST['status']);
    
    // Validate that the status is one of our allowed options
    if (in_array($new_status, ['Active', 'Scheduled', 'Draft'])) {
        $status_stmt = $conn->prepare("UPDATE products SET status = ? WHERE id = ?");
        $status_stmt->bind_param("si", $new_status, $product_id);
        if ($status_stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
        $status_stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid status value']);
    }
    exit(); // Stop script execution here for AJAX requests
}

// 3. HANDLE ADMIN LOGIN SUBMISSION
$login_error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login_btn'])) {
    $admin_user = trim($_POST['admin_user']);
    $admin_pass = trim($_POST['admin_pass']);

    // Hardcoded credentials for secure admin-only access panel bypass
    if ($admin_user === 'admin' && $admin_pass === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php?view=dashboard");
        exit();
    } else {
        $login_error = "Invalid administrator credentials.";
    }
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
// Determine active administrative view panel link parameters - changed default from 'products' to 'dashboard'
$current_view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';

// 4. RENDER LOGIN INTERFACE IF NOT LOGGED IN
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Gateway - Artisanly</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: #F3F3F3; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-card { background: #fff; width: 100%; max-width: 420px; padding: 40px 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border: 1px solid #cbd5e1; text-align: center; }
        .logo-img { height: 50px; width: auto; object-fit: contain; border-radius: 15px; margin-bottom: 20px; }
        .login-title { font-size: 1.4rem; color: #333; font-weight: 600; margin-bottom: 8px; }
        .login-subtitle { font-size: 0.85rem; color: #64748b; margin-bottom: 25px; }
        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 500; color: #4a5568; margin-bottom: 6px; }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i { position: absolute; left: 12px; color: #94a3b8; font-size: 0.95rem; }
        .input-control { width: 100%; padding: 10px 12px 10px 38px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; outline: none; transition: border 0.2s; }
        .input-control:focus { border-color: #7d4516; }
        .error-msg { background: #fee2e2; color: #b91c1c; font-size: 0.85rem; padding: 10px; border-radius: 6px; margin-bottom: 20px; text-align: left; display: flex; align-items: center; gap: 8px; }
        .login-submit { width: 100%; background: #7d4516; color: #fff; border: none; padding: 12px; border-radius: 6px; font-size: 0.95rem; font-weight: 500; cursor: pointer; transition: background 0.2s; margin-top: 10px; }
        .login-submit:hover { background: #613510; }
        .back-home { display: inline-block; margin-top: 20px; font-size: 0.85rem; color: #7d4516; text-decoration: none; font-weight: 500; }
        .back-home:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="images/ar.png" alt="Logo" class="logo-img">
        <h2 class="login-title">Control Hub Access</h2>
        <p class="login-subtitle">Please authenticate to verify management permissions.</p>

        <?php if (!empty($login_error)): ?>
            <div class="error-msg">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?php echo $login_error; ?></span>
            </div>
        <?php endif; ?>

        <form action="admin.php" method="POST">
            <div class="form-group">
                <label>Admin Username</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user-shield"></i>
                    <input type="text" name="admin_user" class="input-control" placeholder="Enter username" required autocomplete="off">
                </div>
            </div>
            <div class="form-group">
                <label>Security Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="admin_pass" class="input-control" placeholder="Enter password" required>
                </div>
            </div>
            <button type="submit" name="admin_login_btn" class="login-submit">Authenticate</button>
        </form>
    </div>
</body>
</html>
<?php
exit();
endif;

// =========================================================================
// 5. MAIN PROTECTED DASHBOARD CONTENT (EXECUTED ONLY AFTER AUTHENTICATION)
// =========================================================================

// Handle sending an outbound message from Admin down to a customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_reply_btn'])) {
    $target_user = $_POST['target_user'];
    $reply_text = trim($_POST['reply_content']);
    
    if (!empty($reply_text) && !empty($target_user)) {
        $msg_stmt = $conn->prepare("INSERT INTO messages (sender, receiver, message_text) VALUES ('admin', ?, ?)");
        $msg_stmt->bind_param("ss", $target_user, $reply_text);
        $msg_stmt->execute();
        $msg_stmt->close(); 
        header("Location: admin.php?view=notifications&active_user=" . urlencode($target_user));
        exit();
    }
}

// Handle adding a new product directly inside the views modal processing framework
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product_btn'])) {
    $p_name = trim($_POST['p_name']);
    $p_category = $_POST['p_category'];
    $p_price = floatval($_POST['p_price']);
    $p_desc = trim($_POST['p_desc']);
    $p_image = "img1.jpeg"; // Fallback placeholder if no files are processed

    $add_stmt = $conn->prepare("INSERT INTO products (name, category, price, description, image, status) VALUES (?, ?, ?, ?, ?, 'Active')");
    $add_stmt->bind_param("ssdss", $p_name, $p_category, $p_price, $p_desc, $p_image);
    $add_stmt->execute();
    $add_stmt->close();
    header("Location: admin.php?view=products");
    exit();
}

$active_chat_user = isset($_GET['active_user']) ? $_GET['active_user'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Hub Management Panel - Artisanly</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #7d4516;
            --brand-bg: #F3F3F3;
            --sidebar-width: 260px;
        }
        * { font-family: 'Poppins', sans-serif; box-sizing: border-box; }
        body { background-color: var(--brand-bg); min-height: 100vh; overflow-x: hidden; font-size: 0.9rem; }
        
        /* Left Navigation Sidebar Layout Shell Styles */
        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #FFFFFF;
            border-right: 1px solid #E2E8F0;
            padding: 25px 20px;
            z-index: 100;
        }
        .sidebar-brand {
            margin-bottom: 35px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-brand img {
            height: 45px;
            width: auto;
            object-fit: contain;
            border-radius: 8px;
        }
        .sidebar-brand span {
            font-size: 18px;
            font-weight: 700;
            color: #0F172A;
        }
        .nav-menu { list-style: none; padding: 0; margin: 0; }
        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #64748B;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .nav-item-link:hover, .nav-item-link.active-node {
            background-color: #F9E9DC;
            color: var(--brand-primary);
            font-weight: 600;
        }
        .submenu-list { list-style: none; padding-left: 30px; margin-top: 4px; }
        .submenu-link {
            display: block;
            padding: 8px 0;
            font-size: 13px;
            color: #64748B;
            text-decoration: none;
        }
        .submenu-link:hover, .submenu-link.active-sub { color: var(--brand-primary); font-weight: 500; }

        /* Main Workspace Section Content Layout */
        .main-workspace {
            margin-left: var(--sidebar-width);
            padding: 40px;
        }
        .header-action-bar {
            background: #FFFFFF;
            padding: 16px 24px;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }
        .btn-brand-add {
            background-color: #7d4516;
            color: #FFFFFF;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
            border: none;
        }
        .btn-brand-add:hover { background-color: #613510; color: #FFFFFF; }
        
        /* Color-Coded Status Dropdowns & Badges Styles */
        .status-select { font-size: 12px; font-weight: 500; padding: 6px 12px; border-radius: 50px; border: 1px solid transparent; outline: none; cursor: pointer; display: inline-block; }
        .status-select.Active { background-color: #DEF7EC; color: #03543F; }
        .status-select.Scheduled { background-color: #EBF5FF; color: #1E429F; }
        .status-select.Draft { background-color: #FEF08A; color: #713F12; }

        .product-thumbnail { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; }
        
        .chat-container { height: 400px; overflow-y: auto; background-color: #F9FAFB; border: 1px solid #E2E8F0; border-radius: 8px; padding: 15px; }
        .chat-bubble { max-width: 75%; padding: 10px 14px; border-radius: 8px; margin-bottom: 12px; font-size: 0.85rem; line-height: 1.4; }
        .chat-bubble.sent { background-color: #E2E8F0; color: #1E293B; margin-left: auto; }
        .chat-bubble.received { background-color: var(--brand-primary); color: #FFFFFF; }
    </style>
</head>
<body>

    <!-- 1. LEFT SIDEBAR NAVIGATION PANEL -->
    <div class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="images/ar.png" alt="Artisanly Logo">
            <span>Artisanly Admin</span>
        </div>
        <ul class="nav-menu">
            <li><a href="admin.php?view=dashboard" class="nav-item-link <?php echo $current_view==='dashboard'?'active-node':'';?>"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li>
                <a href="admin.php?view=products" class="nav-item-link <?php echo ($current_view==='products'||$current_view==='categories')?'active-node':'';?>"><i class="fa-solid fa-box"></i> Products</a>
                <?php if($current_view === 'products' || $current_view === 'categories'): ?>
                    <ul class="submenu-list">
                        <li><a href="admin.php?view=products" class="submenu-link <?php echo $current_view==='products'?'active-sub':'';?>"><i class="fa-solid fa-list"></i> Product List</a></li>
                        <li><a href="admin.php?view=categories" class="submenu-link <?php echo $current_view==='categories'?'active-sub':'';?>"><i class="fa-solid fa-tags"></i> Categories</a></li>
                    </ul>
                <?php endif; ?>
            </li>
            <li><a href="admin.php?view=sales" class="nav-item-link <?php echo $current_view==='sales'?'active-node':'';?>"><i class="fa-solid fa-cart-shopping"></i> Sales</a></li>
            <li><a href="admin.php?view=customers" class="nav-item-link <?php echo $current_view==='customers'?'active-node':'';?>"><i class="fa-solid fa-users"></i> Customers</a></li>
            <li><a href="admin.php?view=analytics" class="nav-item-link <?php echo $current_view==='analytics'?'active-node':'';?>"><i class="fa-solid fa-chart-line"></i> Analytics</a></li>
            <li><a href="admin.php?view=notifications" class="nav-item-link <?php echo $current_view==='notifications'?'active-node':'';?>"><i class="fa-solid fa-envelope"></i> Notifications</a></li>
            <li><a href="admin.php?view=settings" class="nav-item-link <?php echo $current_view==='settings'?'active-node':'';?>"><i class="fa-solid fa-sliders"></i> Settings</a></li>
        </ul>
    </div>

    <!-- MAIN APP CANVAS FRAME WORKSPACE -->
    <div class="main-workspace">
        
        <!-- 2. HEADER & ACTION BAR -->
        <div class="header-action-bar d-flex justify-content-between align-items-center">
            <h4 class="m-0 font-bold text-capitalize" id="workspace-title"><?php echo $current_view; ?></h4>
            <div class="d-flex align-items-center gap-3">
                
                <!-- Operational Search Component Block - Rendered ONLY in the Product Section -->
                <?php if($current_view === 'products'): ?>
                    <form action="admin.php" method="GET" class="d-flex align-items-center bg-light rounded-pill px-3 py-1">
                        <input type="hidden" name="view" value="products">
                        <input type="text" name="search" placeholder="Search item..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" class="bg-transparent border-0 outline-none style-none font-size-13" style="outline: none;">
                        <button type="submit" class="border-0 bg-transparent"><i class="fa-solid fa-magnifying-glass text-muted"></i></button>
                    </form>
                    <button class="btn btn-light rounded-pill px-3 font-size-13" onclick="alert('Filters configured to standard rules.')"><i class="fa-solid fa-filter"></i> Filter</button>
                    <a href="admin.php?view=products" class="btn btn-light rounded-pill px-3 font-size-13">See All</a>
                    <button class="btn btn-brand-add text-white rounded-pill" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="fa-solid fa-plus"></i> Add Product</button>
                <?php endif; ?>

            </div>
        </div>

        <!-- MODULE ROUTER RENDERING BLOCKS -->
        <?php if($current_view === 'dashboard'): 
            // DYNAMIC QUERIES FOR METRICS
            $rev_query = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed' OR status = 'ordered' OR status IS NULL");
            $rev_row = $rev_query->fetch_assoc();
            $total_revenue = $rev_row['total'] ? $rev_row['total'] : 0;

            $order_query = $conn->query("SELECT COUNT(*) as total FROM orders");
            $order_row = $order_query->fetch_assoc();
            $total_orders = $order_row['total'] ? $order_row['total'] : 0;

            $prod_count_query = $conn->query("SELECT COUNT(*) as total FROM products");
            $prod_count_row = $prod_count_query->fetch_assoc();
            $total_products = $prod_count_row['total'] ? $prod_count_row['total'] : 0;

            $msg_query = $conn->query("SELECT COUNT(DISTINCT sender) as total FROM messages WHERE sender != 'admin'");
            $msg_row = $msg_query->fetch_assoc();
            $total_chats = $msg_row['total'] ? $msg_row['total'] : 0;
        ?>
            <div class="row g-4">
                <div class="col-md-3"><div class="p-4 bg-white rounded-4 shadow-sm border-start border-4" style="border-color: var(--brand-primary) !important;"><h5>Total Products</h5><h2><?php echo $total_products; ?></h2></div></div>
                <div class="col-md-3"><div class="p-4 bg-white rounded-4 shadow-sm border-start border-success border-4"><h5>Total Revenue</h5><h2>Rs. <?php echo number_format($total_revenue); ?></h2></div></div>
                <div class="col-md-3"><div class="p-4 bg-white rounded-4 shadow-sm border-start border-warning border-4"><h5>Sales Orders</h5><h2><?php echo $total_orders; ?></h2></div></div>
                <div class="col-md-3"><div class="p-4 bg-white rounded-4 shadow-sm border-start border-info border-4"><h5>Conversations</h5><h2><?php echo $total_chats; ?></h2></div></div>
            </div>

        <?php elseif($current_view === 'products'): ?>
            <!-- DETAILED PRODUCTS DATA LISTING DATA TABLE (ALL ON ONE PAGE) -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 40px;"><input type="checkbox" class="form-check-input"></th>
                                <th>Thumbnail</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Publish Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Handle structural layout search filtering logic cleanly
                            $search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
                            if (!empty($search_term)) {
                                $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC");
                                $like_term = "%" . $search_term . "%";
                                $stmt->bind_param("s", $like_term);
                                $stmt->execute();
                                $prod_res = $stmt->get_result();
                            } else {
                                $prod_res = $conn->query("SELECT * FROM products ORDER BY id DESC");
                            }

                            if($prod_res && $prod_res->num_rows > 0):
                                while($p = $prod_res->fetch_assoc()):
                                    $current_status = isset($p['status']) ? $p['status'] : 'Active';
                            ?>
                                <tr>
                                    <td class="ps-4"><input type="checkbox" class="form-check-input"></td>
                                    <td><img src="images/<?php echo htmlspecialchars($p['image']); ?>" class="product-thumbnail" alt="Thumb"></td>
                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($p['name']); ?></td>
                                    <td><?php echo htmlspecialchars($p['category']); ?></td>
                                    <td>Rs. <?php echo number_format($p['price']); ?></td>
                                    <td>
                                        <select class="form-select form-select-sm status-select <?php echo $current_status; ?>" onchange="updateProductStatus(this, <?php echo $p['id']; ?>)">
                                            <option value="Active" <?php echo $current_status === 'Active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="Scheduled" <?php echo $current_status === 'Scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                            <option value="Draft" <?php echo $current_status === 'Draft' ? 'selected' : ''; ?>>Draft</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-light me-1" style="color: var(--brand-primary);">Edit</a>
                                        <a href="#" class="btn btn-sm btn-light text-danger">Delete</a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile;
                            else: ?>
                                <tr><td colspan="7" class="text-center p-5 text-muted">No craft products discovered in inventory logs.</td></tr>
                            <?php endif; if(isset($stmt)) { $stmt->close(); } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif($current_view === 'categories'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Wall Decor</li>
                    <li class="list-group-item">Lamps</li>
                    <li class="list-group-item">Tableware</li>
                    <li class="list-group-item">Resin Art</li>
                </ul>
            </div>

        <?php elseif($current_view === 'sales'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Order ID</th><th>Username</th><th>Payment</th><th>Total Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php 
                            $o_res = $conn->query("SELECT * FROM orders ORDER BY id DESC");
                            while($o = $o_res->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $o['id']; ?></td>
                                    <td><?php echo htmlspecialchars($o['username']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo strtoupper($o['payment_method']); ?></span></td>
                                    <td class="text-success fw-semibold">Rs. <?php echo number_format($o['total_amount']); ?></td>
                                    <td><span class="badge bg-success rounded-pill px-3 py-1"><?php echo $o['status'] ? $o['status'] : ''; ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif($current_view === 'customers'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>ID</th><th>Username</th><th>Email Address</th><th>Phone</th><th>Address</th></tr></thead>
                        <tbody>
                            <?php 
                            $u_res = $conn->query("SELECT * FROM users ORDER BY id DESC");
                            while($u = $u_res->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $u['id']; ?></td>
                                    <td class="fw-semibold" style="color: var(--brand-primary);">@<?php echo htmlspecialchars($u['username']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($u['address']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif($current_view === 'analytics'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
                <i class="fa-solid fa-chart-line fa-3x mb-3 text-secondary"></i>
                <h3>Performance Analytics Engine</h3>
                <p>Interactive tracking charts and weekly metrics reporting interfaces accumulate live processing data cleanly.</p>
            </div>

        <?php elseif($current_view === 'notifications'): ?>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="list-group shadow-sm rounded-4 overflow-hidden">
                        <?php
                        // MERGED UNION QUERY: Fetches all clients who have messaged OR ordered something 
                        $chatters_query = "
                            SELECT DISTINCT sender AS client_user FROM messages WHERE sender != 'admin'
                            UNION
                            SELECT DISTINCT username AS client_user FROM orders
                            ORDER BY client_user ASC";
                            
                        $chatters = $conn->query($chatters_query);
                        while($c = $chatters->fetch_assoc()):
                            $is_act = ($c['client_user'] === $active_chat_user);
                        ?>
                            <a href="admin.php?view=notifications&active_user=<?php echo urlencode($c['client_user']); ?>" class="list-group-item list-group-item-action" style="<?php echo $is_act ? 'background-color: #fff; border-left: 4px solid #7d4516; font-weight: 600;' : ''; ?>">
                                <i class="fa-regular fa-user me-2"></i><?php echo htmlspecialchars($c['client_user']); ?>
                            </a>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="chat-container mb-3" id="adminScrollChat">
                        <?php if(!empty($active_chat_user)): 
                            $chat_stmt = $conn->prepare("SELECT * FROM messages WHERE (sender=? AND receiver='admin') OR (sender='admin' AND receiver=?) ORDER BY created_at ASC");
                            $chat_stmt->bind_param("ss", $active_chat_user, $active_chat_user);
                            $chat_stmt->execute();
                            $chats = $chat_stmt->get_result();
                            
                            if ($chats->num_rows > 0):
                                while($ch = $chats->fetch_assoc()):
                                    $side = ($ch['sender'] === 'admin') ? 'sent' : 'received';
                        ?>
                                    <div class="chat-bubble <?php echo $side; ?>">
                                        <strong><?php echo htmlspecialchars($ch['sender']); ?>:</strong><br>
                                        <?php echo htmlspecialchars($ch['message_text']); ?>
                                    </div>
                        <?php 
                                endwhile;
                            else:
                        ?>
                                <p class="text-center text-muted pt-5">No previous thread history. You can initiate a proactive outbound message to this ordering customer below.</p>
                        <?php 
                            endif;
                            $chat_stmt->close(); 
                        ?>
                        <?php else: ?>
                            <p class="text-center text-muted pt-5">Select a customer thread layout link from the left to begin helpdesk interactions.</p>
                        <?php endif; ?>
                    </div>
                    <?php if(!empty($active_chat_user)): ?>
                        <form action="admin.php?view=notifications" method="POST" class="d-flex gap-2">
                            <input type="hidden" name="target_user" value="<?php echo htmlspecialchars($active_chat_user); ?>">
                            <input type="text" name="reply_content" class="form-control rounded-3" placeholder="Type response to client..." required autocomplete="off">
                            <button type="submit" name="admin_reply_btn" class="btn btn-dark rounded-pill px-4">Send</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

        <?php elseif($current_view === 'settings'): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5" style="max-width: 500px;">
                <div class="mb-3">
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <span class="text-secondary">Disconnect Session Workspace</span>
                    <a href="admin.php?action=logout" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="fa-solid fa-power-off me-2"></i>Log out</a>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- BOOTSTRAP ADD PRODUCT CAPTURE DIALOG FRAME MODAL -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="admin.php?view=products" method="POST" class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 ps-4 pt-4">
                    <h5 class="modal-title fw-bold">Add New Product Listing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-2">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Product Title</label>
                        <input type="text" name="p_name" class="form-control rounded-3" required placeholder="e.g. Handmade Flower Pot">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Category</label>
                        <select name="p_category" class="form-select rounded-3">
                            <option value="Wall Decor">Wall Decor</option>
                            <option value="Lamps">Lamps</option>
                            <option value="Tableware">Tableware</option>
                            <option value="Resin Art">Resin Art</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Price (Rs.)</label>
                        <input type="number" step="0.01" name="p_price" class="form-control rounded-3" required placeholder="4500">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Product Description</label>
                        <textarea name="p_desc" class="form-control rounded-3" rows="3" placeholder="Enter details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pe-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_product_btn" class="btn btn-dark rounded-pill px-4">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle Integration -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var chatDiv = document.getElementById("adminScrollChat");
        if(chatDiv) { chatDiv.scrollTop = chatDiv.scrollHeight; }

        function updateProductStatus(selectElement, productId) {
            const newStatus = selectElement.value;
            selectElement.className = "form-select form-select-sm status-select " + newStatus;

            const formData = new FormData();
            formData.append('update_status_ajax', '1');
            formData.append('product_id', productId);
            formData.append('status', newStatus);

            fetch('admin.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    alert('Error updating status: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Network connection breakdown prevents database logging operations.');
            });
        }
    </script>
</body>
</html>