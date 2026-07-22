<?php
include('auth.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['method'])) {
    $username = $_SESSION['username'];
    $payment_method = $_POST['method'];
    
    // Recalculate totals (Similar to payment.php layout)
    $subtotal = 0;
    $total_items_count = 0;
    $items_to_place = [];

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
                $items_to_place[] = $row; // Keep details for order_items insertion
            }
        }
    } else {
        header("Location: product.php");
        exit();
    }

    $delivery_fee = (isset($_SESSION['shipping_type']) && $_SESSION['shipping_type'] === 'pickup') ? 90.00 : 220.00;
    $platform_fee = 10.00;
    $total_amount = $subtotal + $delivery_fee + $platform_fee;

    // Apply extra COD fee if chosen
    if ($payment_method === 'cod') {
        $cod_fee = round($total_amount * 0.07);
        if ($cod_fee > 100) $cod_fee = 100;
        $total_amount += $cod_fee;
    }

    // 1. Insert into orders table
    $initial_status = "ordered";
    $order_stmt = $conn->prepare("INSERT INTO orders (username, total_amount, payment_method, status, created_at) VALUES (?, ?, ?, ?, NOW())");
    $order_stmt->bind_param("sdss", $username, $total_amount, $payment_method, $initial_status);
    
    if ($order_stmt->execute()) {
        $order_id = $conn->insert_id; // Retrieve the newly created Order ID

        // 2. Insert individual line items into order_items table
        $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, price, quantity) VALUES (?, ?, ?, ?)");
        
        foreach ($items_to_place as $product) {
            $product_id = $product['id'];
            $price = $product['price'];
            $quantity = $_SESSION['cart'][$product_id];
            
            $item_stmt->bind_param("iidi", $order_id, $product_id, $price, $quantity);
            $item_stmt->execute();
        }

        // Set a session flash message marking a fresh order alert trigger
        $_SESSION['admin_alert'] = [
            'msg' => "NEW ORDER RECEIVED!",
            'order_id' => $order_id,
            'customer' => $username,
            'amount' => $total_amount
        ];

        // Clear user's active checkout cart
        unset($_SESSION['cart']);

        // Redirect to a success confirmation view for customer
        header("Location: profile.php?order_success=1");
        exit();
    } else {
        echo "Error placement process failed. Please check backend log records.";
    }
}
?>