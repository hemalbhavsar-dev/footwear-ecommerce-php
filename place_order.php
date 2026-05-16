<?php
session_start();
include 'db_config.php';
require_once('razorpay-php-master/Razorpay.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Session not set. Please log in again.";
    exit();
}

$user_id = $_SESSION['user_id'];
$shipping_address = $_POST['shipping_address'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'COD';  
$total_price = $_POST['total_price'] ?? 0;

if ($total_price <= 0) {
    echo "Invalid total price.";
    exit();
}

// Insert Order
$sql = "INSERT INTO orders (user_id, order_status, total_amount, shipping_address, payment_status) 
        VALUES (?, 'pending', ?, ?, 'pending')";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ids", $user_id, $total_price, $shipping_address);
mysqli_stmt_execute($stmt);
$order_id = mysqli_insert_id($conn);

// Check if cart_items exists before proceeding with the loop
if (isset($_SESSION['cart_items']) && !empty($_SESSION['cart_items'])) {
    // Insert Order Items
    foreach ($_SESSION['cart_items'] as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];
        $price_purchase = $item['price_at_addition'];
        $size = $item['size'];
        $color = $item['color'];

        $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price_purchase, size, color) 
                     VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_item = mysqli_prepare($conn, $sql_item);
        mysqli_stmt_bind_param($stmt_item, "iiidss", $order_id, $product_id, $quantity, $price_purchase, $size, $color);
        mysqli_stmt_execute($stmt_item);
    }
} else {
    // Handle empty cart (optional, depending on how you want to display it)
    echo "Your cart is empty. No items to place an order.";
    exit();
}

// Insert Shipping Details
$sql_shipping = "INSERT INTO shipping (order_id, shipping_method, shipping_status, shipping_address, shipping_cost) 
                 VALUES (?, ?, 'pending', ?, 0)";
$stmt_shipping = mysqli_prepare($conn, $sql_shipping);
mysqli_stmt_bind_param($stmt_shipping, "iss", $order_id, $payment_method, $shipping_address);
mysqli_stmt_execute($stmt_shipping);

// Insert Payment Record
$payment_status = 'pending';
$sql_payment = "INSERT INTO payments (order_id, payment_method, payment_status, payment_date, amount) 
                VALUES (?, ?, ?, NOW(), ?)";
$stmt_payment = mysqli_prepare($conn, $sql_payment);
mysqli_stmt_bind_param($stmt_payment, "issd", $order_id, $payment_method, $payment_status, $total_price);
mysqli_stmt_execute($stmt_payment);

// Clear Cart After Order
$sql_clear_cart_items = "DELETE FROM cart_items WHERE cart_id = (SELECT cart_id FROM shopping_cart WHERE user_id = ?)";
$stmt_clear_cart = mysqli_prepare($conn, $sql_clear_cart_items);
mysqli_stmt_bind_param($stmt_clear_cart, "i", $user_id);
mysqli_stmt_execute($stmt_clear_cart);

$sql_clear_shopping_cart = "DELETE FROM shopping_cart WHERE user_id = ?";
$stmt_clear_cart_main = mysqli_prepare($conn, $sql_clear_shopping_cart);
mysqli_stmt_bind_param($stmt_clear_cart_main, "i", $user_id);
mysqli_stmt_execute($stmt_clear_cart_main);

// Unset session cart data
unset($_SESSION['cart_items']);

// Success Message (No Redirect)
echo "<div class='success-container'>
    <div class='checkmark'>
        <div class='circle'></div>
        <div class='tick'></div>
    </div>
    <p class='success-message'>Your order has been placed successfully!</p>
    <a href='homepage.php' class='shop-btn'>Continue Shopping</a>
</div>";
?>

<style>
    body { background-color: #4CAF50; font-family: 'Poppins', sans-serif; text-align: center; }
    .success-container { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
    .success-message { font-size: 1.5em; color: white; margin-top: 20px; }
    .shop-btn { background-color: white; color: black; padding: 12px 20px; font-size: 1.2em; font-weight: 600; text-decoration: none; border-radius: 5px; }
    .circle { width: 100px; height: 100px; background-color: white; border-radius: 50%; display: inline-block; position: relative; }
    .tick { position: absolute; top: 50%; left: 50%; width: 50px; height: 25px; border: 5px solid green; border-top: none; border-right: none; transform: translate(-50%, -50%) rotate(-45deg); }
</style>
