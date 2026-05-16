<?php
session_start(); // Start the session at the top once

include 'db_config.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    // Redirect to a login page or show an error message
    echo 'You do not have permission to access this page.';
    exit(); // Stop the script execution
}

// Fetch all orders
$sql_orders = "SELECT * FROM orders ORDER BY order_id DESC";
$orders_result = mysqli_query($conn, $sql_orders);
// Fetch all return orders
$sql_returns = "SELECT * FROM orders WHERE order_id IN (SELECT order_id FROM return_product) ORDER BY order_id DESC";
$returns_result = mysqli_query($conn, $sql_returns);

// Handle updating return status and issuing refund
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_return'])) {
    $order_id = $_POST['order_id'];
    $return_status = $_POST['return_status'];
    $refund_amount = $_POST['refund_amount'];

    // Update return status in the return_product table
    $update_return_status = "UPDATE return_product SET return_status = '$return_status' WHERE order_id = $order_id";
    mysqli_query($conn, $update_return_status);

    // If the return is approved, issue the refund
    if ($return_status == 'approved') {
        $update_order_status = "UPDATE orders SET total_amount = total_amount - $refund_amount WHERE order_id = $order_id";
        mysqli_query($conn, $update_order_status);

        // Optionally, you can create a record for the refund (for tracking)
        $refund_query = "INSERT INTO refunds (order_id, refund_amount, refund_date) VALUES ($order_id, $refund_amount, NOW())";
        mysqli_query($conn, $refund_query);
    }

    // Redirect back to the orders page to reflect changes
    header("Location: orders.php");
    exit();
}
?>
<?php
// Example of the admin side to approve return and issue refund

include 'db_config.php'; // Ensure the connection to the database is correct

if (isset($_POST['approve_return'])) {
    $order_id = $_POST['order_id'];

    // Update the status to 'Refund Issued' when the return is approved
    $sql_update_status = "UPDATE orders SET order_status = 'refund_issued' WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $sql_update_status);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $order_id);
        $update_result = mysqli_stmt_execute($stmt);

        if ($update_result) {
            echo "Return approved and refund issued successfully!";
        } else {
            echo "Error: Unable to update status.";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Error: Query preparation failed.";
    }
}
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
        <h1>MANAGE &nbsp;&nbsp;ORDERS</h1>

        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User ID</th>
                    <th>Total Amount</th>
                    <th>Shipping Address</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                    <tr>
                        <td><?php echo $order['order_id']; ?></td>
                        <td><?php echo $order['user_id']; ?></td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td><?php echo htmlspecialchars($order['shipping_address']); ?></td>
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
                        <td>
                            <a href="view_order.php?order_id=<?php echo $order['order_id']; ?>">View</a>
                            <form action="update_order_status.php" method="POST" style="display:inline;">
                                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                <select name="order_status" required>
                                    <option value="shipped" <?php echo ($order['order_status'] == 'shipped') ? 'selected' : ''; ?> style="color: green;">Shipped</option>
                                    <option value="cancelled" <?php echo ($order['order_status'] == 'cancelled') ? 'selected' : ''; ?> style="color: red;">Cancelled</option>
                                    <option value="pending" <?php echo ($order['order_status'] == 'pending') ? 'selected' : ''; ?> style="color: yellow;">Pending</option>
                                </select>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <h2 style="margin-top:60px; margin-bottom:40px;">RETURN ORDERS</h2>
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Total Amount</th>
                <th>Shipping Address</th>
                <th>Status</th>
                <th>Return Status</th>
                <th>Refund Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($order = mysqli_fetch_assoc($returns_result)): ?>
                <tr>
                    <td><?php echo $order['order_id']; ?></td>
                    <td><?php echo $order['user_id']; ?></td>
                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td><?php echo htmlspecialchars($order['shipping_address']); ?></td>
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
                    <td>
                        <?php
                        // Assume return status is available in return_product table
                        $return_status = "No Return";
                        $return_query = "SELECT return_status FROM return_product WHERE order_id = " . $order['order_id'];
                        $return_result = mysqli_query($conn, $return_query);
                        if ($return_row = mysqli_fetch_assoc($return_result)) {
                            $return_status = ucfirst($return_row['return_status']);
                        }
                        echo "<span style='color:orange;'>Return: " . $return_status . "</span>";
                        ?>
                    </td>
                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td>
                        <!-- Form to change return status and issue refund -->
                        <form action="orders.php" method="POST" style="display:inline;">
                            <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                            <select name="return_status" required>
                                <option value="pending" <?php echo ($return_status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="approved" <?php echo ($return_status == 'approved') ? 'selected' : ''; ?>>Approved</option>
                                <option value="rejected" <?php echo ($return_status == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                            <input type="number" name="refund_amount" placeholder="Refund Amount" required>
                            <button type="submit" name="update_return">Update Return</button>
                        </form>
                    </td>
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