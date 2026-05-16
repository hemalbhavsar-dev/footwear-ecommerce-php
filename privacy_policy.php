<?php include 'config.php';?>
<!DOCTYPE html>
<html lang="en">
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>BedRock</title>
    <link rel="stylesheet" href="privacy_policy.css?v=<?= $version ?>">
</head>

<body>
    <header class='navbar'>
        <div class='logo'>BEDROCK</div>
        <nav>
            <ul class="nav-links">
                <li><a href="homepage.php">HOME</a></li>
                <li><a href="new_arrivals.php#new-arrivals" class="smooth-scroll">NEW ARRIVALS</a></li>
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
        </div>
    </header>
    <div class="container">
        <h1>PRIVACY POLICY</h1>
        <p>Last Updated: February 2025</p>

        <div class="policy-section">
            <h2>1. Introduction</h2>
            <p>Welcome to our website. Your privacy is important to us. This policy explains how we collect, use, and protect your information.</p>
        </div>

        <div class="policy-section">
            <h2>2. Information We Collect</h2>
            <p>We collect personal information such as your name, email when you use our services.
                And we provide only cash on delivery payment method, so you don't have to share your banking details.
            </p>
        </div>

        <div class="policy-section">
            <h2>3. How We Use Your Information</h2>
            <p>Your data is used to improve our services, process transactions, and provide customer support.</p>
        </div>

        <div class="policy-section">
            <h2>4. Return Policy for COD Orders</h2>
            <p>We accept returns for Cash on Delivery (COD) orders under the following conditions:</p>
                <li>Returns must be requested within **7 days** of delivery.</li>
                <li>The product must be **unused, in its original packaging, and with all tags intact**.</li>
                <li>Refunds will be issued and refund will give you on the location while order pickup.</li>
                <li>If product is defective, Return will be not approve.</li>
                <li>To initiate return, request for return within 7 days of delivery.</li>
</ul>
        </div>

        <div class="policy-section">
            <h2>5. Cookies</h2>
            <p>We use cookies to enhance your experience. You can disable cookies in your browser settings.</p>
        </div>

        <div class="policy-section">
            <h2>6. Third-Party Sharing</h2>
            <p>We do not sell or share your personal data with third parties without your consent.</p>
        </div>

        <div class="policy-section">
            <h2>7. Contact Us</h2>
            <p>If you have any questions about our privacy policy, please contact us at <a href="mailto:bedrockfootwear@gmail.com">bedrockfootwear@gmail.com</a>.</p>
        </div>
    </div>
    <footer>
    <p style="color:white;">&copy; 2025 Bedrock Footwear. All Rights Reserved.</p>
    </footer>
</body>
</html>
