<?php
include 'db_config.php';

// Check if category_id is passed via POST
if (isset($_POST['category_id']) && is_numeric($_POST['category_id'])) {
    $category_id = intval($_POST['category_id']); // Ensure it's a valid number

    // Delete query
    $sql = "DELETE FROM `categories` WHERE `category_id` = $category_id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        // Redirect back to categories.php after deletion
        header("Location: categories.php?status=delete");
        exit;
    } else {
        echo "<p>Error deleting category: " . $conn->error . "</p>";
    }
} else {
    echo "<p>Invalid category ID.</p>";
}
