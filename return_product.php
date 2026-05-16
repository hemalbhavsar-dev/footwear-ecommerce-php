<?php
// Start the session at the top to use $_SESSION
session_start();

include 'db_config.php';

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Make sure the user is logged in and session exists
    if (!isset($_SESSION['user_id'])) {
        echo "User is not logged in.";
        exit;
    }

    $user_id = $_SESSION['user_id']; // Get user ID from session

    // Step 1: Ensure the order and product exist.
    $check_order_sql = "SELECT oi.product_id FROM orders o
                        JOIN order_items oi ON o.order_id = oi.order_id
                        WHERE o.order_id = ? AND o.user_id = ?";
    $stmt_check_order = mysqli_prepare($conn, $check_order_sql);

    if (!$stmt_check_order) {
        echo "Query failed: " . mysqli_error($conn);
        exit;
    }

    mysqli_stmt_bind_param($stmt_check_order, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt_check_order);
    $result_check_order = mysqli_stmt_get_result($stmt_check_order);

    if ($result_check_order && mysqli_num_rows($result_check_order) > 0) {
        // Order and product exist, proceed with the return
        $product_id = mysqli_fetch_assoc($result_check_order)['product_id'];

        // Step 2: Insert the return request into the return_product table (without return reason)
        $return_date = date('Y-m-d');
        $insert_sql = "INSERT INTO return_product (order_id, user_id, product_id, return_date, return_status)
                       VALUES (?, ?, ?, ?, 'pending')";

        $stmt_insert = mysqli_prepare($conn, $insert_sql);

        if (!$stmt_insert) {
            echo "Query failed: " . mysqli_error($conn);
            exit;
        }

        mysqli_stmt_bind_param($stmt_insert, "iiis", $order_id, $user_id, $product_id, $return_date);

        if (mysqli_stmt_execute($stmt_insert)) {
            header('Location: profile.php?status=return-approved');
            exit;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid order or product.";
    }

    mysqli_stmt_close($stmt_check_order);
    mysqli_stmt_close($stmt_insert);
    mysqli_close($conn);
}
?>
