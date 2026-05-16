<?php
session_start();
include 'db_config.php';
require_once('razorpay-php-master/Razorpay.php');  // Include Razorpay SDK

$payment_id = $_GET['payment_id'] ?? null;
$order_id = $_GET['order_id'] ?? null;

if (!$payment_id || !$order_id) {
    echo "Invalid payment details.";
    exit();
}

$api = new Razorpay\Api\Api('your_razorpay_api_key', 'your_razorpay_api_secret');  // Replace with your actual API keys

// Verify the payment with Razorpay
try {
    $payment = $api->payment->fetch($payment_id);  // Fetch payment details from Razorpay

    if ($payment->status == 'captured') {
        // Update the order payment status in the database
        $sql = "UPDATE orders SET payment_status = 'paid' WHERE order_id = $order_id";
        if (mysqli_query($conn, $sql)) {
            echo "Payment successful! Your order has been confirmed.";
        } else {
            echo "Error updating order payment status: " . mysqli_error($conn);
        }
    } else {
        echo "Payment failed or was not captured.";
    }
} catch (Exception $e) {
    echo "Error verifying payment: " . $e->getMessage();
    exit();
}
?>
