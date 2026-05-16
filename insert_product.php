<?php
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $brand = $_POST['brand'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $target_dir = "img/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $image_url = '';

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image_url = $target_file;
    } else {
        die("Error uploading file.");
    }

    $sql = "INSERT INTO products (product_name, brand, category, description, price, stock, image_url) 
            VALUES ('$product_name', '$brand', '$category', '$description', $price, $stock, '$image_url')";

    if ($conn->query($sql) === TRUE) {
        echo "Product added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();
}
?>
