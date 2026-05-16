<?php
include 'db_config.php';

// Check if category_id is passed in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $category_id = intval($_GET['id']); // Make sure it's a valid number

    // Fetch current category data
    $sql = "SELECT `name` FROM `categories` WHERE `category_id` = $category_id";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $current_name = $row['name'];
    } else {
        die("<p>Category not found or invalid ID.</p>");
    }
} else {
    die("<p>Invalid category ID.</p>");
}

// Handle form submission for updating the category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $category_id = intval($_POST['category_id']); // Ensure it's a valid number
    $new_category_name = trim($_POST['new_category_name']);

    if (!empty($new_category_name)) {
        // Escape the category name to prevent SQL injection
        $new_category_name = mysqli_real_escape_string($conn, $new_category_name);

        // Update query
        $sql = "UPDATE `categories` SET `name` = '$new_category_name' WHERE `category_id` = $category_id";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: categories.php?status=update");
            exit;
        } else {
            echo "<p>Error updating category: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>Category name cannot be empty.</p>";
    }
}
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
    <title>Edit Category</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 55px;
            font-family: "Red Rose";
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 20px;
            font-family: "Poppins";
        }

        .form-group input {
            margin-top: 10px;
            font-family: "Poppins"; 
            margin-bottom: 15px;
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .button{
            display: flex;
            gap: 20px;
        }
        .btn {
            padding: 10px 15px;
            color: #fff;
            background-color:rgb(29, 109, 34);
            font-family: "Poppins"; 
            border: none;
            height: 40px;
            width: 200px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Edit Category</h1>
        <form method="POST" action="">
            <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
            <div class="form-group">
                <label for="new_category_name">Category Name:</label>
                <input type="text" id="new_category_name" name="new_category_name" value="<?php echo htmlspecialchars($current_name); ?>" required>
            </div>
            <div class="button">
            <button type="submit" name="update" class="btn">Update Category</button>
            <a href="#manage-products"><button type="submit" name="update" class="btn" style="background-color:black">Back</button>            </a>
            
            </div>
        </form>
    </div>
</body>

</html>
