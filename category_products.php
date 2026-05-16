<?php
include 'config.php';
include 'db_config.php';

// Get the category_id from the URL
$category_id = $_GET['category_id'] ?? 0;

if (!$category_id) {
    die("Invalid category selection.");
}

// Fetch the category name
$query = "SELECT name FROM categories WHERE category_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $category_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$category_name = '';

if (mysqli_num_rows($result) > 0) {
    $category = mysqli_fetch_assoc($result);
    $category_name = $category['name'];
} else {
    die("Category not found.");
}

// Fetch products for the selected category, excluding hidden ones
$query = "SELECT * FROM products WHERE category_id = ? AND TRIM(display_page) != 'Hidden'"; // Exclude products marked as 'Hidden'
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $category_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang='en'>

<head>
    <link rel="icon" type="image/png" href="img/Bedrock.png">
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet' />
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Ephesis&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet' />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Red+Rose:wght@300..700&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>BedRock</title>
    <link rel="stylesheet" href="homepage.css?v=<?= $version ?>">
    <script src="homepage.js"></script>
</head>

<body>
    <header class='navbar'>
        <div class='logo'>BEDROCK</div>
        <nav>
            <ul class="nav-links">
                <li><a href="homepage.php">HOME</a></li>
                <li><a href="new_arrivals.php">NEW ARRIVALS</a></li>
                <li class="dropdown">
    <a href="#">CATEGORIES</a>
    <ul class="dropdown-menu">
        <?php
        include 'db_config.php';

        // Fetch all categories
        $sql_categories = "SELECT * FROM categories";
        $result_categories = mysqli_query($conn, $sql_categories);

        if ($result_categories && mysqli_num_rows($result_categories) > 0) {
            while ($category = mysqli_fetch_assoc($result_categories)) {
                echo "<li class='dropdown-submenu'>";
                echo "<a href='category_products.php?category_id=" . urlencode($category['category_id']) . "'>" . htmlspecialchars($category['name']) . "</a>";

                // Fetch product types for the current category
                $sql_types = "SELECT * FROM product_type WHERE category_id = " . $category['category_id'];
                $result_types = mysqli_query($conn, $sql_types);

                // Display the product types (e.g., Sneakers, Sports, Formal)
                if ($result_types && mysqli_num_rows($result_types) > 0) {
                    echo "<ul class='dropdown-menu'>";  // This creates the nested dropdown for product types
                    while ($type = mysqli_fetch_assoc($result_types)) {
                        echo "<li><a href='product_type.php?category_id=" . urlencode($category['category_id']) . "&product_type=" . urlencode($type['name']) . "'>" . htmlspecialchars($type['name']) . "</a></li>";
                    }
                    echo "</ul>";
                }

                echo "</li>";
            }
        } else {
            echo "<li><a href='#'>No categories available</a></li>";
        }
        ?>
    </ul>
</li>

            </ul>
        </nav>

        <a href='login.php' class='login'><button>LOGIN</button></a>
        <div class='icons'>
            <a href='profile.php' class='icon'><img src='img/Account.png' alt='Profile'></a>
            <a href='shoppingcart.php' class='icon'><img src='img/Cart.png' alt='Cart'></a>
            <span class='cartnumber'>0</span>
        </div>
    </header>

    <main>
        <section class="products">
        <h2><?php echo strtoupper(htmlspecialchars($category_name)); ?></h2>
            <div class="product-grid-1">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($product = mysqli_fetch_assoc($result)) {
                        echo "<div class='product-1'>";
                        echo "<a href='product_detail.php?product_id=" . htmlspecialchars($product['product_id']) . "'>";
                        echo "<img src='uploads/" . htmlspecialchars(string: $product['product_image']) . "' alt='" . htmlspecialchars($product['product_name']) . "'>";
                        echo "</a>";
                        echo "<h3>" . htmlspecialchars($product['product_name']) . "</h3>";
                        echo "<p>&#x20b9; " . number_format($product['product_price'], 2) . "</p>";
                        echo "<a href='product_detail.php?product_id=" . htmlspecialchars($product['product_id']) . "'>";
                        echo "<button class='add-to-cart'>View Product</button>";
                        echo "</a>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No products available for this category.</p>";
                }
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Bedrock Footwear. All Rights Reserved.</p>
        <div class='ex'>
            <a href='aboutus.php'>
                <p class='AboutUs'>About Us</p>
            </a>
            <a href='contactus.php'>
                <p class='contact'>Contact Us</p>
            </a>
            <a href='privacy_policy.php'>
                <p class='contact'>Privacy & Policy</p>
            </a>
        </div>
        <div class='pay'>
            <img class='payment' src='img/Paytm_Logo_(standalone).jpeg' alt=''>
            <img class='payment' src='img/60e7f964711cf700048b6a6a.png' alt=''>
        </div>
    </footer>
    <?php mysqli_close($conn); ?>
</body>

</html>

