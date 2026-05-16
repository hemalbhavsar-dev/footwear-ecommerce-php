<?php require_once 'db_config.php';?>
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>BedRock</title>
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="homepage.css?v=<?= $version ?>">
    <script src="homepage.js"></script>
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
        require_once 'db_config.php';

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

    <main>
        <section class="hero">
            <div class="image-slider">
                <img src="img/Showcase.jpeg" alt="Image 1" class="slider-image active">
                <img src="img/Showcase6.jpeg" alt="Image 3" class="slider-image">
                <img src="img/Showcase10.jpeg" alt="Image 3" class="slider-image">
                <img src="img/Showcase11.jpeg" alt="Image 3" class="slider-image">
                <img src="img/Showcase13.jpg" alt="Image 3" class="slider-image">
                <img src="img/Showcase14.jpg" alt="Image 3" class="slider-image">
                <img src="img/Showcase3.jpeg" alt="Image 2" class="slider-image">
                <img src="img/Showcase9.jpeg" alt="Image 2" class="slider-image">
                <img src="img/Showcase4.jpg" alt="Image 3" class="slider-image">
                <img src="img/Showcase12.jpg" alt="Image 3" class="slider-image">

            </div>
            <div class="hero-content">
                <h1>Timeless Craft, Elegant Steps.</h1>
                <div class="b">
                    <a href="#featured-products"><button class="explorebtn">Explore Now</button></a>
                </div>
            </div>
        </section>


        <section class='products'>
            <h2 id="featured-products">FEATURED&nbsp;&nbsp;PRODUCTS</h2>
            <div class='product-grid-1'>
                <?php
                include 'db_config.php';

                $query = "SELECT * FROM products WHERE TRIM(display_page) = 'Homepage' OR TRIM(display_page) = 'Both'";

                $result = mysqli_query($conn, $query);

                if (!$result) {
                    die("Error fetching products: " . mysqli_error($conn));
                }

                if (mysqli_num_rows($result) > 0) {
                    while ($product = mysqli_fetch_assoc($result)) {
                ?>
                        <div class='product-1'>
                            <a href='product_detail.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>'>
                                <img src='uploads/<?php echo htmlspecialchars($product['product_image']); ?>' alt='<?php echo htmlspecialchars($product['product_name']); ?>'>
                            </a>
                            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <p>&#x20b9; <?php echo number_format($product['product_price'], 2); ?></p>
                            <a href='product_detail.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>'>
                                <button type="submit" class="add-to-cart">View Product</button>
                            </a>
                        </div>
                <?php
                    }
                } else {
                    echo "<p>No products available.</p>";
                }

                // No need to call mysqli_close($conn) here anymore
                ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Bedrock Footwear . All Rights Reserved.</p>
        <div class='ex'>
            <a href='aboutus.php'>
                <p class='AboutUs'> About Us</p>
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

    <!-- You no longer need mysqli_close($conn) here -->
</body>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const exploreButton = document.querySelector('.explorebtn');
        const featuredProductsSection = document.getElementById('featured-products');

        exploreButton.addEventListener('click', (e) => {
            e.preventDefault(); // Prevent default anchor behavior
            // Smoothly scroll to the "Featured Products" section
            featuredProductsSection.scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
<script>
    const images = document.querySelectorAll(".slider-image");
    let currentIndex = 0;

    function showNextImage() {
        // Remove active class from the current image
        images[currentIndex].classList.remove("active");

        // Move to the next image
        currentIndex = (currentIndex + 1) % images.length;

        // Add active class to the next image
        images[currentIndex].classList.add("active");
    }

    // Start the slider
    setInterval(showNextImage, 2900); // Change every 3 seconds
</script>

</html>