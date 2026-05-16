<?php
session_start();
include 'db_config.php';

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id || !isset($_POST['cart_item_id']) || !isset($_POST['quantity'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit();
}

$cart_item_id = (int) $_POST['cart_item_id'];
$new_quantity = (int) $_POST['quantity'];

if ($new_quantity < 1) {
    echo json_encode(['success' => false, 'message' => 'Quantity must be at least 1.']);
    exit();
}

// Update quantity in database
$sql = "UPDATE cart_items SET quantity = ? WHERE cart_item_id = ? AND cart_id = (SELECT cart_id FROM shopping_cart WHERE user_id = ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $new_quantity, $cart_item_id, $user_id);
$success = $stmt->execute();

// Get updated total price
$sql_total = "SELECT SUM(ci.price_at_addition * ci.quantity) AS total_price FROM cart_items ci 
              WHERE ci.cart_id = (SELECT cart_id FROM shopping_cart WHERE user_id = ?)";
$stmt_total = $conn->prepare($sql_total);
$stmt_total->bind_param("i", $user_id);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$new_total = $result_total->fetch_assoc()['total_price'] ?? 0;

if ($success) {
    echo json_encode(['success' => true, 'new_total' => $new_total]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update quantity.']);
}

mysqli_close($conn);
?>
