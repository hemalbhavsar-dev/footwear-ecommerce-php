<?php
include 'db_config.php'; // Include the database configuration file

// Check if product_id is set in the URL
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Ensure product_id is a number (for security)
    if (is_numeric($product_id)) {
        // Prepare the DELETE query
        $sql = "DELETE FROM products WHERE product_id = $product_id";

        // Execute the query and check if it was successful
        if (mysqli_query($conn, $sql)) {
            // Redirect back to the admin page with a success message
            header("Location: admin.php?status=delete");
            exit;
        } else {
            // If there was an error, show it
            echo "Error deleting product: " . mysqli_error($conn);
        }
    } else {
        // If the product_id is not valid, show an error
        echo "Invalid product ID.";
    }
} else {
    // If product_id is not set, show an error
    echo "Product ID is missing.";
}

// Close the connection
mysqli_close($conn);
?>
