<?php
session_start();
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_item_id'])) {
    $cart_item_id = intval($_POST['cart_item_id']); // Sanitize input

    // Fetch cart_id associated with the cart_item_id
    $cartQuery = "SELECT cart_id FROM cart_items WHERE cart_item_id = ?";
    $stmt = $conn->prepare($cartQuery);
    $stmt->bind_param("i", $cart_item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $cart_id = $row['cart_id'];

        // Delete the cart item
        $deleteCartItemQuery = "DELETE FROM cart_items WHERE cart_item_id = ?";
        $stmt = $conn->prepare($deleteCartItemQuery);
        $stmt->bind_param("i", $cart_item_id);
        if ($stmt->execute()) {
            // Check if the cart is now empty
            $checkCartQuery = "SELECT COUNT(*) AS total_items FROM cart_items WHERE cart_id = ?";
            $stmt = $conn->prepare($checkCartQuery);
            $stmt->bind_param("i", $cart_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row['total_items'] == 0) {
                // Delete the cart if empty
                $deleteCartQuery = "DELETE FROM shopping_cart WHERE cart_id = ?";
                $stmt = $conn->prepare($deleteCartQuery);
                $stmt->bind_param("i", $cart_id);
                $stmt->execute();
            }

            echo "success"; // This ensures that JavaScript knows the item was removed
            exit();
        } else {
            echo "error";
            exit();
        }
    } else {
        echo "error";
        exit();
    }
} else {
    echo "error";
    exit();
}
?>
