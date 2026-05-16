<?php
session_start(); // Start session to check user login

include 'db_config.php'; // Include database connection

// Debugging output to check session and POST data
echo "<pre>";
print_r($_SESSION);
print_r($_POST);
print_r($_GET);
echo "</pre>";

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve product_id from URL and user_id from session
    $product_id = $_GET['product_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null; // Check if user is logged in

    if (!$product_id) {
        die("Error: Product ID is missing in the URL.");
    }
    if (!$user_id) {
        $_SESSION['error_message'] = "Error: User is not logged in or session expired.";
        header('Location: login.php'); // Redirect to login if not logged in
        exit();
    }

    // Retrieve and sanitize form inputs
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $rating = (int)$_POST['rating'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);

    // Insert review into database
    $sql = "INSERT INTO reviews (product_id, user_id, customer_name, rating, review_text, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())";

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iisis", $product_id, $user_id, $customer_name, $rating, $review_text);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success_message'] = "Review submitted successfully!";
            header("Location: product_detail.php?product_id=$product_id"); // Redirect back to product page
            exit();
        } else {
            echo "Error executing query: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
?>
