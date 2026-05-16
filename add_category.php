<?php

include 'db_config.php';
if (isset($_POST['submit'])) {
    $category_name = trim($_POST['category_name']);

    if (!empty($category_name)) {
        // Insert new category into the database
        $sql = "INSERT INTO `categories`( `name`) VALUES ('$category_name')";
        $result=mysqli_query($conn,$sql);

        if ($result) {
            header("Location: categories.php?status=insert");
            exit;
        }
         else {
            echo "<p>Error adding category: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>Category name cannot be empty.</p>";
    }
}

?>