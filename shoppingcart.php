<?php
session_start();
include 'db_config.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    echo "User not logged in.";
    exit();
}

// Fetch cart details
$sql = "SELECT ci.cart_item_id, ci.product_id, ci.quantity, ci.size, ci.color, ci.price_at_addition, 
               p.product_name, p.product_image 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.product_id 
        WHERE ci.cart_id = (SELECT cart_id FROM shopping_cart WHERE user_id = ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_price = 0;

while ($item = $result->fetch_assoc()) {
    $cart_items[] = $item;
    $total_price += $item['price_at_addition'] * $item['quantity'];
}

// Update session data to persist quantity and total price
$_SESSION['cart_items'] = $cart_items;
$_SESSION['total_price'] = $total_price;

// Fix Undefined Variable Warning
$cart_empty = empty($cart_items);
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
    <link rel='stylesheet' href='shopingcart.css?v=<?= $version ?>'>
    <script defer src='shopingcart.js'></script>
</head>

<style>
    .request {
        display: flex;
        align-items: center;
        margin-top: 15%;
        justify-content: center;
        width: 50%;
        line-height: 50px;
        text-align: center;
        font-family: 'Poppins';
        background: rgb(0, 0, 0);
        height: 120px;
        border-radius: 5px;
        font-size: 1.8em;
        color: white;
        margin-bottom: 100px;
        margin-left: 350px;
    }
</style>

<body>
    <header class="navbar">
        <div class="logo">BEDROCK</div>
        <nav>
            <ul class="nav-links">
                <li><a href="homepage.php">HOME</a></li>
                <li><a href="new_arrivals.php#new-arrivals" class="smooth-scroll">NEW ARRIVALS</a></li>
                <li class="dropdown">
    <a href="#">CATEGORIES</a>
    <ul class="dropdown-menu">
        <?php
        include 'db_config.php';

        // Fetch all categories
        $sql_categories = "SELECT * FROM categories";
        $result_categories = mysqli_query($conn, $sql_categories);

        if ($result_categories && mysqli_num_rows($result_categories) > 0) {
            while ($category = mysqli_fetch_assoc($result_categories)) {
                echo "<li class='dropdown-submenu'>";
                echo "<a href='category_products.php?category_id=" . urlencode($category['category_id']) . "'>" . htmlspecialchars($category['name']) . "</a>";

                // Fetch product types for the current category
                $sql_types = "SELECT * FROM product_type WHERE category_id = " . $category['category_id'];
                $result_types = mysqli_query($conn, $sql_types);

                // Display the product types (e.g., Sneakers, Sports, Formal)
                if ($result_types && mysqli_num_rows($result_types) > 0) {
                    echo "<ul class='dropdown-menu'>";  // This creates the nested dropdown for product types
                    while ($type = mysqli_fetch_assoc($result_types)) {
                        echo "<li><a href='product_type.php?category_id=" . urlencode($category['category_id']) . "&product_type=" . urlencode($type['name']) . "'>" . htmlspecialchars($type['name']) . "</a></li>";
                    }
                    echo "</ul>";
                }

                echo "</li>";
            }
        } else {
            echo "<li><a href='#'>No categories available</a></li>";
        }
        ?>
    </ul>
</li>


            </ul>
        </nav>
        <div class="icons">
            <a href="profile.php" class="icon"><img src="img/Account.png" alt="Profile"></a>
            <span class="cartnumber"><?= count($_SESSION['cart_items'] ?? []) ?></span>
        </div>
    </header>

    <main>
    <div class="cart-top" style="width: max-content;">
        <h1>Your Cart</h1>
        <h2>Total: ₹&nbsp;<span id="total-price"><?= number_format($total_price, 2); ?></span></h2>
    </div>

    <div class="cart-container">
        <?php if (!$cart_empty): ?>
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item" id="cart-item-<?php echo $item['cart_item_id']; ?>">
                    <img src="uploads/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>">
                    <div>
                        <h2><?php echo htmlspecialchars($item['product_name']); ?></h2>
                        <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>
                        <p>Color: <span style="background-color: <?php echo htmlspecialchars($item['color']); ?>; padding: 5px; border-radius: 5px; color: #fff;">
                                <?php echo htmlspecialchars($item['color']); ?>
                            </span></p>

                        <p>Price: ₹&nbsp;<?php echo number_format($item['price_at_addition'], 2); ?></p>

                        <label for="quantity-<?php echo $item['cart_item_id']; ?>">Quantity:</label>
                        <input type="number" id="quantity-<?php echo $item['cart_item_id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" 
                               onchange="updateQuantity(<?php echo $item['cart_item_id']; ?>, this.value, <?php echo $item['price_at_addition']; ?>)">

                        <p>Item Total:&nbsp;&nbsp;₹<span id="item-total-<?php echo $item['cart_item_id']; ?>" class="item-total-price">
                                <?php echo number_format($item['price_at_addition'] * $item['quantity'], 2); ?>
                            </span></p>

                        <button type="button" class="remove-btn" onclick="removeItem(<?php echo $item['cart_item_id']; ?>)">Remove</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty">Your cart is empty.</p>
        <?php endif; ?>
    </div>

    <div class="cart-buttons">
        <?php if (!$cart_empty): ?>
            <form action="payment_page.php" method="POST">
                <input type="hidden" name="total_price" id="total_price_hidden" value="<?= $total_price ?>">
                <button type="submit" id="checkout-btn" name="payment_method" value="razorpay">Checkout</button>
            </form>
        <?php endif; ?>
        <a href="homepage.php"><button id="continue-shopping-btn">Continue Shopping</button></a>
    </div>
</main>

<footer>
    <p>&copy; 2025 Bedrock Footwear. All Rights Reserved.</p>
</footer>

<script>
    function removeItem(cartItemId) {
        if (!confirm("Are you sure you want to remove this item?")) {
            return;
        }

        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'cart_item_id=' + cartItemId
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                document.getElementById(`cart-item-${cartItemId}`).remove();
                updateCartTotal(); // Update total after removal
                alert("Item removed from cart.");
            } else {
                alert("Error removing item. Please try again.");
            }
        })
        .catch(error => console.error("Error:", error));
    }

    function updateQuantity(cartItemId, newQuantity, pricePerItem) {
    fetch('update_quantity.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `cart_item_id=${cartItemId}&quantity=${newQuantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Calculate the new item total and format it with spaces correctly
            let itemTotal = (pricePerItem * newQuantity).toFixed(2);
            document.getElementById(`item-total-${cartItemId}`).textContent = ` ${itemTotal}`;

            // Update the overall total price and ensure proper formatting
            let total = data.new_total.toFixed(2);
            document.getElementById("total-price").textContent = ` ${total}`;
            document.getElementById("total_price_hidden").value = total;
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error("Error:", error));
}

</script>

</body>
</html>
