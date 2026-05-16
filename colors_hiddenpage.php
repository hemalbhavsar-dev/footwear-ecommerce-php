<?php include 'config.php'; ?>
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


    <section class='products'>
        <h2 id="featured-products">Colors</h2>
        <div class='product-grid-1'>
            <?php
            include 'db_config.php';

            $query = "SELECT * FROM products WHERE TRIM(display_page) = 'Hidden'";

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
                    </div>
            <?php
                }
            } else {
                echo "<p>No products available.</p>";
            }
            mysqli_close($conn);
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
        </div>
        <div class='pay'>
            <img class='payment' src='img/Paytm_Logo_(standalone).jpeg' alt=''>
            <img class='payment' src='img/60e7f964711cf700048b6a6a.png' alt=''>
        </div>
    </footer>
    <?php mysqli_close($conn); ?>
</body>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const exploreButton = document.querySelector('.explorebtn');
        const featuredProductsSection = document.getElementById('featured-products');

        exploreButton.addEventListener('click', () => {
            // Smoothly scroll to the "Featured Products" section
            featuredProductsSection.scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>

</html>