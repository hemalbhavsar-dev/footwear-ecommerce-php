<?php
session_start();
session_regenerate_id(true); // Prevents session fixation

include 'db_config.php';

// Debugging: Check if session exists
if (!isset($_SESSION['user_id'])) {
    echo "<p class='request'>Session user_id is missing! Please Login or Register to see your cart.<br>Thank You</p>";
    exit();
}

$user_id = $_SESSION['user_id'];
echo "<p>Debug: Logged in as User ID: $user_id</p>"; // Debugging step

$product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
$size = mysqli_real_escape_string($conn, $_POST['size'] ?? '');
$color = mysqli_real_escape_string($conn, $_POST['color'] ?? '');

if (!$size || !$color) {
    echo "<p>Please select a size and color!</p>";
    exit();
}

// Debugging: Check if database connection is working
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if the user already has a cart
$cart_query = "SELECT cart_id FROM shopping_cart WHERE user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

if (!$cart_result) {
    die("Error in cart query: " . mysqli_error($conn));
}

if (mysqli_num_rows($cart_result) > 0) {
    $cart = mysqli_fetch_assoc($cart_result);
    $cart_id = $cart['cart_id'];
} else {
    $create_cart_query = "INSERT INTO shopping_cart (user_id) VALUES ($user_id)";
    $create_cart_result = mysqli_query($conn, $create_cart_query);
    
    if (!$create_cart_result) {
        die("Error creating cart: " . mysqli_error($conn));
    }
    
    $cart_id = mysqli_insert_id($conn);
}

// Check if the product with the selected size and color is already in the cart
$check_item_query = "SELECT * FROM cart_items WHERE cart_id = $cart_id AND product_id = $product_id AND size = '$size' AND color = '$color'";
$check_item_result = mysqli_query($conn, $check_item_query);

if (!$check_item_result) {
    die("Error in checking cart item: " . mysqli_error($conn));
}

if (mysqli_num_rows($check_item_result) > 0) {
    $update_item_query = "UPDATE cart_items SET quantity = quantity + 1 WHERE cart_id = $cart_id AND product_id = $product_id AND size = '$size' AND color = '$color'";
    $update_item_result = mysqli_query($conn, $update_item_query);

    if (!$update_item_result) {
        die("Error updating cart item: " . mysqli_error($conn));
    }
} else {
    $product_price_query = "SELECT product_price FROM products WHERE product_id = $product_id";
    $product_price_result = mysqli_query($conn, $product_price_query);

    if (!$product_price_result) {
        die("Error fetching product price: " . mysqli_error($conn));
    }

    $product_price = mysqli_fetch_assoc($product_price_result)['product_price'];

    $add_item_query = "INSERT INTO cart_items (cart_id, product_id, quantity, price_at_addition, size, color) 
                       VALUES ($cart_id, $product_id, 1, $product_price, '$size', '$color')";
    $add_item_result = mysqli_query($conn, $add_item_query);

    if (!$add_item_result) {
        die("Error adding item to cart: " . mysqli_error($conn));
    }
}

// Debugging: Show success message
echo "<p>Item successfully added to cart!</p>";

// Redirect to shopping cart
header("Location: shoppingcart.php");
exit();
?>
