<?php
session_start();  // Start session to access user info (optional)

include 'db_config.php';  // Your database connection

// Ensure the user is logged in (optional)
if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to perform this action.";
    exit();
}

// Get the order ID and new order status from the POST request
$order_id = $_POST['order_id'] ?? null;
$order_status = $_POST['order_status'] ?? null;

if (!$order_id || !$order_status) {
    echo "Invalid order or status.";
    exit();
}

mysqli_autocommit($conn, false);  // Disable auto-commit for transaction

try {
    // Update the order status to the new value in the orders table
    $sql_update_order = "UPDATE orders SET order_status = '$order_status' WHERE order_id = $order_id";
    if (!mysqli_query($conn, $sql_update_order)) {
        throw new Exception("Error updating order status: " . mysqli_error($conn));
    }

    // Update the payment status in the orders table
    if ($order_status == 'shipped') {
        $sql_update_order_payment = "UPDATE orders SET payment_status = 'successful' WHERE order_id = $order_id";
        if (!mysqli_query($conn, $sql_update_order_payment)) {
            throw new Exception("Error updating payment status in orders table: " . mysqli_error($conn));
        }
    } elseif ($order_status == 'pending') {
        $sql_update_order_payment = "UPDATE orders SET payment_status = 'pending' WHERE order_id = $order_id";
        if (!mysqli_query($conn, $sql_update_order_payment)) {
            throw new Exception("Error updating payment status in orders table: " . mysqli_error($conn));
        }
    } elseif ($order_status == 'cancelled') {
        $sql_update_order_payment = "UPDATE orders SET payment_status = 'failed' WHERE order_id = $order_id";
        if (!mysqli_query($conn, $sql_update_order_payment)) {
            throw new Exception("Error updating payment status in orders table: " . mysqli_error($conn));
        }
    } elseif ($order_status == 'delivered') {
        // Payment status stays successful when delivered
        $sql_update_order_payment = "UPDATE orders SET payment_status = 'successful' WHERE order_id = $order_id";
        if (!mysqli_query($conn, $sql_update_order_payment)) {
            throw new Exception("Error updating payment status in orders table: " . mysqli_error($conn));
        }
    }

    // Update the shipping status if the order status is 'shipped'
    if ($order_status == 'shipped') {
        // Update shipping table
        $sql_update_shipping = "UPDATE shipping SET shipping_status = 'shipped' WHERE order_id = $order_id";
        if (!mysqli_query($conn, $sql_update_shipping)) {
            throw new Exception("Error updating shipping status: " . mysqli_error($conn));
        }

        // Update payment status to 'successful' in payments table
        $sql_update_payment = "UPDATE payments SET payment_status = 'successful' WHERE order_id = $order_id";
        if (!mysqli_query($conn, $sql_update_payment)) {
            throw new Exception("Error updating payment status in payments table: " . mysqli_error($conn));
        }
    }
    // Make sure 'successfull' matches exactly with your ENUM definition
if ($order_status == 'shipped') {
    $sql_update_payment = "UPDATE orders SET payment_status = 'successfull' WHERE order_id = $order_id";
    $result = mysqli_query($conn, $sql_update_payment);
    if (!$result) {
        die("Error updating payment status: " . mysqli_error($conn));
    }
}


    // Commit the transaction if everything succeeds
    mysqli_commit($conn);

    echo "Order and payment status updated successfully!";
} catch (Exception $e) {
    // Rollback the transaction if any error occurs
    mysqli_rollback($conn);
    echo "Transaction failed: " . $e->getMessage();
} finally {
    mysqli_autocommit($conn, true);  // Re-enable auto-commit
}
?>
