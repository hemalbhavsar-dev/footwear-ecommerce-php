<?php
session_start();
include 'db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p class='request'>Please Login or Register to proceed!<br>Thank You</p>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart ID for the user
$sql_cart = "SELECT cart_id FROM shopping_cart WHERE user_id = ?";
$stmt_cart = $conn->prepare($sql_cart);
$stmt_cart->bind_param("i", $user_id);
$stmt_cart->execute();
$result_cart = $stmt_cart->get_result();
$row_cart = $result_cart->fetch_assoc();

if (!$row_cart) {
    echo "<p class='request'>Your cart is empty. Start shopping now!<br>Thank You</p>";
    exit();
}

$cart_id = $row_cart['cart_id'];

// Fetch cart items from database
$sql = "SELECT ci.*, p.product_name, p.product_image, p.product_price 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.product_id 
        WHERE ci.cart_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cart_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;

while ($item = $result->fetch_assoc()) {
    $cart_items[] = $item;
    $total_price += $item['price_at_addition'] * $item['quantity'];
}

// Check if cart is empty
if (empty($cart_items)) {
    echo "<p class='request'>Your cart is empty. Start shopping now!<br>Thank You</p>";
    exit();
}
?>

<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang='en'>

<head>
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Ephesis&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com'>
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin>
    <link href='https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap' rel='stylesheet'>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Shopping Cart</title>
    <link rel='stylesheet' href='checkout.css?v=<?= $version ?>'>
    <script defer src='shopingcart.js'></script>
</head>

<body>
<header class='navbar'>
        <div class='logo'>BEDROCK</div>
        <div class='checkout'>CHECKOUT</div>
        <div class='icons'>
            <a href='profile.php' class='icon'><img src='img/Account.png' alt='Profile'></a>
        </div>
    </header>

    <main>
        <h1>Review Your Order</h1>

        <div class="order-summary">
            <h2>Order Details</h2>
            <div class="order-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <img src="uploads/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                        <div>
                            <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                            <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>
                            <p>Color: <span style="background-color: <?php echo htmlspecialchars($item['color']); ?>; padding: 5px; border-radius: 5px; color: #fff;">
                                    <?php echo htmlspecialchars($item['color']); ?>
                                </span></p>
                            <p>Price: ₹<?php echo number_format($item['price_at_addition'], 2); ?></p>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                            <p>Total: ₹<?php echo number_format($item['price_at_addition'] * $item['quantity'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <h3>Total Price: ₹ <?php echo number_format($total_price, 2); ?></h3>
        </div>

        <div class="shipping-details">
            <form action="place_order.php" method="POST">
                <label for="address">Shipping Address</label>
                <textarea id="address" name="shipping_address" required></textarea>

                <label for="payment_method">Choose Payment Method</label>
                <select id="payment_method" name="payment_method" required>
                    <option value="cod">Cash on Delivery</option>
                </select>

                <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">

                <button type="submit">Place Order</button>
            </form>
        </div>

        <a href="shoppingcart.php">
            <button type="button" style="background-color: #000000; color: white; padding: 12px 20px; font-family: 'Poppins', sans-serif; margin-left: 365px; margin-top: 30px; font-size: 1.2em; font-weight: 600; border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s;">
                Back to Cart
            </button>
        </a>
    </main>

    <footer>
        <p>&copy; 2025 Bedrock Footwear. All Rights Reserved.</p>
    </footer>
</body>

</html>
