<?php
session_start();
include 'db_config.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    echo 'You do not have permission to access this page.';
    exit();
}

// Check if the order_id is set in the URL
if (!isset($_GET['order_id'])) {
    echo "Invalid Order ID.";
    exit();
}

$order_id = $_GET['order_id'];

// Fetch order details
$sql_order = "SELECT * FROM orders WHERE order_id = $order_id";
$order_result = mysqli_query($conn, $sql_order);
$order = mysqli_fetch_assoc($order_result);

// Fetch order items (product details)
$sql_order_items = "SELECT oi.*, p.product_name, p.product_image, oi.size AS item_size, oi.color AS item_color
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.product_id
                    WHERE oi.order_id = $order_id";
$order_items_result = mysqli_query($conn, $sql_order_items);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
  <title>Admin Panel</title>
    <link rel="stylesheet" href="orders.css"> <!-- Link to your CSS file -->
    <style>
        .order-details-table, .order-items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 50px;
        }
        .order-details-table th, .order-items-table th {
            background-color: #f2f2f2;
            padding: 10px;
            font-family: 'Montserrat', sans-serif;
            text-align: center;
        }
        .order-details-table td, .order-items-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        .order-items-table img {
            width: 100px;
            height: auto;
        }
        .order-items-table td img {
            width: 60px;
            height: 60px;
        }
        footer{
            margin-top: -30px;
        }
    </style>
</head>
<body>
<header class="navbar">
    <div class="logo">BEDROCK Admin</div>
    <nav>
      <ul class="nav-links">
      <li><a href="admin.php">DASHBOARD</a></li>
        <li><a href="categories.php">CATEGORIES</a></li>
        <li><a href="users.php">USERS</a></li>
        <li><a href="login.php" class="logout-btn" style="color: white;">LOGOUT</a></li>
      </ul>
    </nav>
  </header>

    <main>
        <h1>Order Details - Order ID: <?php echo $order['order_id']; ?></h1>

        <!-- Order Details Table -->
        <table class="order-details-table">
            <tr>
                <th style="text-align:left">User ID</th>
                <td><?php echo $order['user_id']; ?></td>
            </tr>
            <tr>
                <th  style="text-align:left">Total Amount</th>
                <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
            </tr>
            <tr>
                <th  style="text-align:left">Shipping Address</th>
                <td><?php echo htmlspecialchars($order['shipping_address']); ?></td>
            </tr>
            <tr>
                <th  style="text-align:left">Status</th>
                <td>
                    <?php
                        if ($order['order_status'] == 'pending') {
                            echo "<span style='color:orange;'>Pending</span>";
                        } elseif ($order['order_status'] == 'shipped') {
                            echo "<span style='color:blue;'>Shipped</span>";
                        } elseif ($order['order_status'] == 'completed') {
                            echo "<span style='color:green;'>Completed</span>";
                        } else {
                            echo "<span style='color:red;'>Cancelled</span>";
                        }
                    ?>
                </td>
            </tr>
        </table>

        <!-- Order Items Table -->
        <h2 style="font-family: 'Montserrat', sans-serif; margin-bottom:35px;">Order Items</h2>
        <table class="order-items-table">
            <thead>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Quantity</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = mysqli_fetch_assoc($order_items_result)): ?>
                    <tr>
                        <td><img src="uploads/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>"></td>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td><?php echo htmlspecialchars($item['item_size']); ?></td>
                        <td><?php echo htmlspecialchars($item['item_color']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>₹<?php echo number_format($item['price_purchase'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2025 Bedrock Footwear. All Rights Reserved.</p>
    </footer>
</body>
</html>
