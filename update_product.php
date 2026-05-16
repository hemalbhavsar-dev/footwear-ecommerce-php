<?php
include 'db_config.php';

// Check if the product_id is set in the URL
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Fetch the current product details from the database
    $sql = "SELECT * FROM products WHERE product_id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $product_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);

        if (!$product) {
            echo "Product not found.";
            exit;
        }
    } else {
        echo "Error fetching product details.";
        exit;
    }

    // Handle form submission to update product
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_description = $_POST['product_description'];
        $product_stock = $_POST['product_stock'];

        // Define the upload directory
        $upload_dir = 'uploads/';  

        // Ensure the upload directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Handle file upload if a new product image is selected
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $image_name = uniqid() . '.' . pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            $image_path = $upload_dir . $image_name;

            // Move the uploaded product image to the target folder
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $image_path)) {
                $product_image = $image_name;
            } else {
                echo "Error uploading product image.";
                exit;
            }
        } else {
            // Use the existing image if no new product image is uploaded
            $product_image = $product['product_image'];
        }

        // Handle extra images upload
        $extra_image_paths = $product['extra_images']; // Preserve existing images
        if (isset($_FILES['extra_images']) && !empty($_FILES['extra_images']['name'][0])) {
            $image_names = []; // Initialize an array to store uploaded image names
    
            foreach ($_FILES['extra_images']['name'] as $key => $file_name) {
                if ($_FILES['extra_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
    
                    // Validate the file extension (allow specific image types)
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    if (in_array(strtolower($file_extension), $allowed_extensions)) {
                        // Generate a unique name for the file to avoid collisions
                        $new_file_name = uniqid() . '.' . $file_extension;
                        $target_file = $upload_dir . $new_file_name;
    
                        // Move the uploaded file to the target directory
                        if (move_uploaded_file($_FILES['extra_images']['tmp_name'][$key], $target_file)) {
                            $image_names[] = $new_file_name; // Store the file name for database entry
                        }
                    }
                }
            }
    
            // Check if images were successfully uploaded and saved
            if (!empty($image_names)) {
                if (!empty($extra_image_paths)) {
                    $extra_image_paths .= ',' . implode(',', $image_names);
                } else {
                    $extra_image_paths = implode(',', $image_names);
                }
            }
        }

        // Update the product information in the database
        $update_sql = "UPDATE products SET product_name = ?, product_price = ?, product_description = ?, product_stock = ?, product_image = ?, extra_images = ? WHERE product_id = ?";
        if ($update_stmt = mysqli_prepare($conn, $update_sql)) {
            // Bind parameters to the prepared statement
            mysqli_stmt_bind_param($update_stmt, 'sdssssi', $product_name, $product_price, $product_description, $product_stock, $product_image, $extra_image_paths, $product_id);

            if (mysqli_stmt_execute($update_stmt)) {
                // Redirect to admin.php with success message
                header("Location: admin.php?status=update");
                exit;
            } else {
                echo "Error updating product: " . mysqli_error($conn);
            }

            mysqli_stmt_close($update_stmt);
        }
    }
} else {
    echo "No product ID specified.";
    exit;
}

// Close the database connection
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" type="image/png" href="img/Bedrock.png">
<link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap' rel='stylesheet'/>
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet'/>
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Ephesis&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet'/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Red+Rose:wght@300..700&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="stylesheet" href="admin.css">
</head>
<style>
    /* General reset and body styling */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f4f4;
    color: #333;
    padding: 20px;
}

/* Header styling */
header {
    text-align: center;
    margin-bottom: 20px;
}

header h1 {
    font-family: "Poppins";
    font-size: 2rem;
    font-weight: normal;
    color: #333;
}

/* Main content styling */
main {
    max-width: 800px;
    margin: 0 auto;
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Form styling */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Label and input field styling */
label {
    font-size: 1rem;
    font-weight: 500;
    color: #555;
    font-family: "Poppins";
}

input, textarea {
    margin-top: 10px;
    margin-bottom: 10px;
    padding: 10px;
    font-size: 1rem;
    border: 1px solid #ddd;
    font-family: "Poppins";
    border-radius: 5px;
    outline: none;
    transition: border-color 0.3s;
}


input:focus, textarea:focus {
    border-color:rgb(0, 0, 0);
}

textarea {
    resize: vertical;
    min-height: 100px;
}

/* File input and image styling */
input[type="file"] {
    padding: 10px;
    background-color:rgb(0, 0, 0);
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

input[type="file"]:hover {
    background-color: #0056b3;
}

img {
    height: 200px;
width: 200px;
    display: block;
    margin-top: 15px;
    /* max-width: 100%;
    height: auto; */
    border-radius: 8px;
}

/* Button styling */
button {
    background-color: black;
    color: white;
    padding: 12px 20px;
    font-size: 1rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
    width: 100%;
    text-align: center;
}

button:hover {
    background-color: #333;
}

/* Link styling */
a {
    text-decoration: none;
}
</style>
<body>
    <header>
        <h1>Update Product</h1>
    </header>

    <main>
        <form action="update_product.php?product_id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
            <label for="product_name">Product Name:</label>
            <input type="text" name="product_name" id="product_name" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>

            <label for="product_price">Price:</label>
            <input type="number" name="product_price" id="product_price" value="<?php echo htmlspecialchars($product['product_price']); ?>" required>

            <label for="product_description">Product Description:</label>
            <textarea name="product_description" id="product_description" required><?php echo htmlspecialchars($product['product_description']); ?></textarea>

            <label for="product_stock">Stock:</label>
            <input type="number" name="product_stock" id="product_stock" value="<?php echo htmlspecialchars($product['product_stock']); ?>" required>

            <label for="product_image">Product Image:</label>
            <input type="file" name="product_image" id="product_image" accept="image/*">
            <input type="file" name="extra_images[]" multiple>
            <img src="uploads/<?php echo htmlspecialchars($product['product_image']); ?>" alt="Current Product Image" width="100">
            
            <a href="admin.php"><button type="submit">Update Product</button></a>
        </form>
    </main>
</body>
</html>