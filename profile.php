<?php
// Start session only if not already active
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'db_config.php'; // Ensure this includes the correct database connection

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = (int)$_SESSION['user_id']; // Cast to integer for security

// Fetch user data using a prepared statement
$sql_user = "SELECT * FROM users WHERE user_id = ?";
$stmt_user = mysqli_prepare($conn, $sql_user);
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);

if ($result_user) {
    $user = mysqli_fetch_assoc($result_user);
    $first_name = htmlspecialchars($user['first_name']);
    $last_name = htmlspecialchars($user['last_name']);
    $email = htmlspecialchars($user['email']);
    $phone_number = htmlspecialchars($user['phone_number']);
    $address = htmlspecialchars($user['address']);
    $city = htmlspecialchars($user['city']);
} else {
    echo "User not found.";
    exit;
}
mysqli_stmt_close($stmt_user);

// Fetch user orders
$sql_orders = "SELECT o.order_id, p.product_name, p.product_image, oi.size, oi.color, 
    oi.price_purchase, oi.quantity, o.total_amount, o.order_status, o.created_at 
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN products p ON oi.product_id = p.product_id
    WHERE o.user_id = ?";

$stmt_orders = mysqli_prepare($conn, $sql_orders);
mysqli_stmt_bind_param($stmt_orders, "i", $user_id);
mysqli_stmt_execute($stmt_orders);
$orders_result = mysqli_stmt_get_result($stmt_orders);
$order_count = mysqli_num_rows($orders_result);
mysqli_stmt_close($stmt_orders);
?>

<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang='en'>

<head>
<link rel="icon" type="image/png" href="img/Bedrock.png">
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Ephesis&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet' />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Red+Rose:wght@300..700&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Profile</title>
    <link rel='stylesheet' href='profile.css?v=<?= $version ?>'>
</head>
<style>
    /* General Table Styling */
    .orders-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        font-family: 'Poppins', sans-serif;
    }

    .orders-table th,
    .orders-table td {
        padding: 12px 15px;
        text-align: center;
        border: 1px solid #ddd;
    }

    .orders-table th {
        background-color: #f4f4f4;
        color: #333;
        font-weight: bold;
        font-size: 1rem;
    }

    .orders-table td {
        font-size: 0.9rem;
    }

    .orders-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .orders-table tr:hover {
        background-color: #f1f1f1;
    }

    .orders-table .total-row {
        font-weight: bold;
        background-color: #e6f7ff;
    }

    .orders-table .action-btns {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .cancel-btn,
    .return-btn {
        padding: 8px 15px;
        border-radius: 5px;
        font-size: 0.9rem;
        font-weight: normal;
        cursor: pointer;
        width: 100px;
    }

    .cancel-btn {
        background-color: rgb(0, 0, 0);
        color: white;
        border: none;
    }

    .return-btn {
        background-color: rgb(213, 41, 41);
        color: white;
        border: none;
    }

    .cancel-btn:hover {
        background-color: #ff1a1a;
    }

    /* Styling for Order Information */
    .orders-table .order-id {
        font-weight: bold;
        color: #2c3e50;
    }

    .orders-table .status-pending {
        color: orange;
    }

    .orders-table .status-shipped {
        color: blue;
    }

    .orders-table .status-completed {
        color: green;
    }

    .orders-table .status-cancelled {
        color: red;
    }

    /* Add some spacing and alignment */
    .orders-table td img {
        width: 60px;
        height: 60px;
        object-fit: cover;
    }
</style>

<body>
    <header class='navbar'>
        <div class='logo'>BEDROCK</div>
        <nav>
            <ul class="nav-links">
                <li><a href="homepage.php">HOME</a></li>
                <li><a href="new_arrivals.php">NEW ARRIVALS</a></li>
                <li class="dropdown">
                    <a href="#">CATEGORIES</a>
                    <ul class="dropdown-menu">
                        <?php
                        include 'db_config.php';
                        $sql_categories = "SELECT * FROM categories";
                        $result_categories = mysqli_query($conn, $sql_categories);

                        if ($result_categories && mysqli_num_rows($result_categories) > 0) {
                            while ($category = mysqli_fetch_assoc($result_categories)) {
                                echo "<li class='dropdown-submenu'>";
                                echo "<a href='category_products.php?category_id=" . urlencode($category['category_id']) . "'>" . htmlspecialchars($category['name']) . "</a>";
                                $sql_types = "SELECT * FROM product_type WHERE category_id = " . $category['category_id'];
                                $result_types = mysqli_query($conn, $sql_types);
                                if ($result_types && mysqli_num_rows($result_types) > 0) {
                                    echo "<ul class='dropdown-menu'>";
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
        <a href='login.php' class='logout'><button>LOGOUT</button></a>
        <div class='icons'>
            <a href='profile.php' class='icon'><img src='img/Account.png' alt='Profile'></a>
            <a href='shoppingcart.php' class='icon'><img src='img/Cart.png' alt='Cart'></a>
            <span class='cartnumber'>0</span>
        </div>
    </header>

    <section class='profile'>
        <div class='profile-container'>
            <div class='profile-info'>
                <h1 class='user'><?php echo $first_name . ' ' . $last_name; ?></h1>
                <p class='user'>Email: <?php echo $email; ?></p>
                <p class='user'>Phone: <?php echo $phone_number; ?></p>
                <p class='user'>Address: <?php echo $address; ?>, <?php echo $city; ?></p>
                <button class='edit-info' onclick="showEditForm()">Edit Information</button>
            </div>

            <div class="edit-form" style="display: none;">
                <form action="profile.php" method="POST">
                    <label for="first_name">First Name:</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo $first_name; ?>" required>
                    <label for="last_name">Last Name:</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo $last_name; ?>" required>
                    <label for="phone_number">Phone Number:</label>
                    <input type="text" id="phone_number" name="phone_number" value="<?php echo $phone_number; ?>" required>
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" value="<?php echo $address; ?>" required>
                    <label for="city">City:</label>
                    <input type="text" id="city" name="city" value="<?php echo $city; ?>" required>
                    <button type="submit" name="update_info" class="btn">Save Changes</button>
                </form>
            </div>
        </div>
        <div class="order-history" style="margin-top:50px;">
            <h2 style="margin-bottom:50px; margin-left:50px; font-family: 'Montserrat', sans-serif;">Order History</h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product Name</th>
                        <th>Product Image</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($orders_result) > 0): ?>
                        <?php
                        $current_order_id = null;
                        while ($order = mysqli_fetch_assoc($orders_result)):
                            // Only display total amount once per order
                            if ($order['order_id'] != $current_order_id):
                                $current_order_id = $order['order_id'];
                        ?>
                                <tr>
                                    <td colspan="5" style="font-weight:bold;">Order ID: <?php echo $order['order_id']; ?></td>
                                    <td colspan="2">Total Amount: ₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td colspan="2"></td>
                                </tr>
                            <?php endif; ?>
                            <tr>
                                <td></td>
                                <td><?php echo $order['product_name']; ?></td>
                                <td><img src="uploads/<?php echo $order['product_image']; ?>" alt="Product Image" style="width: 50px; height: 50px;"></td>
                                <td><?php echo $order['size']; ?></td>
                                <td><?php echo $order['color']; ?></td>
                                <td></td> <!-- Leave the amount blank here, as it's already displayed once above -->
                                <td><?php
                                    // Display order status
                                    if ($order['order_status'] == 'pending') {
                                        echo "<span style='color:orange;'>Pending</span>";
                                    } elseif ($order['order_status'] == 'shipped') {
                                        echo "<span style='color:blue;'>Shipped</span>";
                                    } elseif ($order['order_status'] == 'completed') {
                                        echo "<span style='color:green;'>Completed</span>";
                                    } elseif ($order['order_status'] == 'refund_issued') {
                                        echo "<span style='color:green;'>Refund Issued</span>";
                                    } else {
                                        echo "<span style='color:red;'>Cancelled</span>";
                                    }
                                    ?></td>
                                <td><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <?php
                                    // Cancel Order Button (Only if the status is not "shipped", "completed", or "refund_issued")
                                    if ($order['order_status'] != 'shipped' && $order['order_status'] != 'completed' && $order['order_status'] != 'refund_issued' && $order['order_status'] != 'cancelled'): ?>
                                        <form action="cancel_order.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                            <button type="submit" class="cancel-btn" style="background:black;color:white;padding: 8px 12px;border-radius: 5px;font-size: 0.9rem; font-weight: normal;border: none;font-size: 1em;cursor: pointer; width:100px">Cancel</button>
                                        </form>
                                   
                                    <?php endif; ?>

                                    <?php
                                    // Return Product Button (Only if the status is "shipped" or "completed" and not "refund_issued")
                                    if (($order['order_status'] == 'shipped' || $order['order_status'] == 'completed') && $order['order_status'] != 'refund_issued'): ?>
                                        <form action="return_product.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                            <button type="submit" class="return-btn" style="background:red;color:white;padding: 8px 12px;border-radius: 5px;font-size: 0.9rem; font-weight: normal;border: none;font-size: 1em;cursor: pointer; width:100px">Return</button>
                                        </form>
                                    <?php elseif ($order['order_status'] == 'refund_issued'): ?>
                                        <span style="color:green;">Refund Issued</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

    <footer>
        <p>&copy; 2025 BedRock Footwear. All Rights Reserved.</p>
    </footer>

    <script>
        function showEditForm() {
            document.querySelector('.profile-info').style.display = 'none';
            document.querySelector('.edit-form').style.display = 'block';
        }
        function showEditForm() {
    document.querySelector('.profile-info').style.display = 'none';
    document.querySelector('.edit-form').style.display = 'block';
}

    </script>
</body>

</html>
<?php
// Handle Profile Update
if (isset($_POST['update_info'])) {
    $updated_first_name = $_POST['first_name'];
    $updated_last_name = $_POST['last_name'];
    $updated_phone_number = $_POST['phone_number'];
    $updated_address = $_POST['address'];
    $updated_city = $_POST['city'];

    $sql_update = "UPDATE users SET first_name=?, last_name=?, phone_number=?, address=?, city=? WHERE user_id=?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "sssssi", $updated_first_name, $updated_last_name, $updated_phone_number, $updated_address, $updated_city, $user_id);
    
    if (mysqli_stmt_execute($stmt_update)) {
        $_SESSION['update_success'] = true;
        header('Location: profile.php');
        exit;
    }
    mysqli_stmt_close($stmt_update);
}
?>