<?php
session_start();
include 'db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details for the shipping address
$sql = "SELECT * FROM users WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Fetch cart items
if (isset($_SESSION['cart_id'])) {
    $cart_id = $_SESSION['cart_id'];
    $sql_cart = "SELECT ci.cart_item_id, ci.product_id, p.product_name, p.product_price, ci.quantity 
                 FROM cart_items ci 
                 JOIN products p ON ci.product_id = p.product_id 
                 WHERE ci.cart_id = '$cart_id'";

    $result_cart = mysqli_query($conn, $sql_cart);

    $totalAmount = 0;
    while ($row = mysqli_fetch_assoc($result_cart)) {
        $totalAmount += $row['product_price'] * $row['quantity'];
    }
} else {
    echo "<p>Your cart is empty.</p>";
    exit();
}

?>

<h2>Checkout</h2>

<form action="process_checkout.php" method="POST">
    <h3>Shipping Address</h3>
    <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required><br>
    <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required><br>
    <textarea name="address" required><?php echo htmlspecialchars($user['address']); ?></textarea><br>
    <input type="text" name="city" value="<?php echo htmlspecialchars($user['city']); ?>" required><br>
    <input type="text" name="state" value="<?php echo htmlspecialchars($user['state']); ?>" required><br>
    <input type="text" name="postal_code" value="<?php echo htmlspecialchars($user['postal_code']); ?>" required><br>
    <input type="text" name="country" value="<?php echo htmlspecialchars($user['country']); ?>" required><br>

    <h3>Payment Method</h3>
    <input type="radio" name="payment_method" value="COD" checked> Cash on Delivery<br>

    <input type="hidden" name="total_amount" value="<?php echo $totalAmount; ?>">

    <button type="submit">Place Order</button>
</form>
