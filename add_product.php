<?php
include 'db_config.php'; // Include database configuration

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize form inputs
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_brand = mysqli_real_escape_string($conn, $_POST['product_brand']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $category_id = mysqli_real_escape_string($conn, $_POST['product_category']);
    $product_type = mysqli_real_escape_string($conn, $_POST['product_type']);
    $product_color = mysqli_real_escape_string($conn, $_POST['product_color']);
    $av_colors = isset($_POST['av_colors']) ? implode(',', $_POST['av_colors']) : '';
    $product_stock = mysqli_real_escape_string($conn, $_POST['product_stock']);
    $product_size = isset($_POST['product_size']) ? implode(',', $_POST['product_size']) : '';
    $display_page = mysqli_real_escape_string($conn, $_POST['display_page']); // Prevent SQL injection

    // Handle file uploads
    $target_dir = "uploads/";
    $main_image = '';
    $image_names = [];
    $extra_image_paths = '';

    // Main image upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $main_image_name = uniqid() . '.' . pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $main_image_target = $target_dir . $main_image_name;

        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $main_image_target)) {
            $main_image = $main_image_name;
        } else {
            die("Error uploading main image.");
        }
    }

    // Extra images upload
    if (isset($_FILES['extra_images']) && count($_FILES['extra_images']['name']) > 0) {
        foreach ($_FILES['extra_images']['name'] as $key => $file_name) {
            if ($_FILES['extra_images']['error'][$key] === UPLOAD_ERR_OK) {
                $new_file_name = uniqid() . '.' . pathinfo($file_name, PATHINFO_EXTENSION);
                $target_file = $target_dir . $new_file_name;

                if (move_uploaded_file($_FILES['extra_images']['tmp_name'][$key], $target_file)) {
                    $image_names[] = $new_file_name;
                }
            }
        }
        $extra_image_paths = implode(',', $image_names);
    }

    // Insert data into database
    $sql = "INSERT INTO products 
        (product_name, product_price, product_brand, product_description, category_id, product_type, product_color, av_colors, product_stock, product_size, product_image, extra_images, display_page) 
        VALUES 
        ('$product_name', '$product_price', '$product_brand', '$product_description', '$category_id', '$product_type', '$product_color', '$av_colors', '$product_stock', '$product_size', '$main_image', '$extra_image_paths', '$display_page')";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php?status=insert");
        exit;
    } else {
        echo "SQL Error: " . mysqli_error($conn);
    }

    // Close the connection
    mysqli_close($conn);
}
?>
