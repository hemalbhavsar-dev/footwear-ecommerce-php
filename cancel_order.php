<?php
include 'db_config.php';
session_start();

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Update order status to 'cancelled'
    $sql = "UPDATE orders SET order_status = 'cancelled' WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $order_id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: profile.php?status=cancelled");
        exit();
    } else {
        header("Location: profile.php?status=failed");
        exit();
    }
}
?>
