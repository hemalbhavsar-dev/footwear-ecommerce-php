<?php
session_start();
include 'db_config.php';
require_once('razorpay-php-master/Razorpay.php');

// Ensure the user is logged in
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo "Please log in first.";
    exit();
}

// Check if the order_id and razorpay_payment_id are set in the URL
if (isset($_GET['order_id']) && isset($_GET['razorpay_payment_id'])) {
    $order_id = $_GET['order_id'];
    $razorpay_payment_id = $_GET['razorpay_payment_id'];

    // Razorpay API credentials
    $api = new Razorpay\Api\Api('rzp_test_V9HS9thvTxZpvy', 'PEV9uJA64v2uf1rbZbyoDpbG'); // Replace with your credentials

    try {
        // Fetch the payment details using Razorpay API
        $payment = $api->payment->fetch($razorpay_payment_id);

        // Check if the payment is successful
        if ($payment->status == 'captured') {
            // Update order status to 'paid' in the 'orders' table
            $updateOrderSql = "UPDATE orders SET payment_status = 'paid', razorpay_payment_id = '$razorpay_payment_id' WHERE order_id = $order_id";
            if (!mysqli_query($conn, $updateOrderSql)) {
                echo "Error updating order status: " . mysqli_error($conn);
                exit();
            }

            // Optionally, send a success message to the user
            echo "<p>Payment successful! Your order has been confirmed.</p>";
        } else {
            // If payment is not successful, mark it as 'failed'
            $updateOrderSql = "UPDATE orders SET payment_status = 'failed' WHERE order_id = $order_id";
            if (!mysqli_query($conn, $updateOrderSql)) {
                echo "Error updating order status: " . mysqli_error($conn);
                exit();
            }

            // Optionally, send a failure message to the user
            echo "<p>Payment failed! Please try again.</p>";
        }

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }
} else {
    echo "Invalid payment details!";
    exit();
}
?>
