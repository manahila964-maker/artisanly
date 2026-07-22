<?php
// Start or resume session tracking and include database connection profiles
include('auth.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    // Sanitize parameters securely
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Guard constraint to verify integrity rules
    if ($product_id > 0 && $quantity > 0) {
        
        // Initialize the cart session array if it does not exist yet
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array();
        }

        // If the item is already inside the basket, increment its value dynamically
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            // Otherwise, append the product to the array map uniquely
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }

    // Redirect the customer smoothly to view their shopping cart items
    header("Location: cart.php");
    exit();
} else {
    // Prevent direct script access violations by pushing requests back to the catalog 
    header("Location: product.php");
    exit();
}
?>