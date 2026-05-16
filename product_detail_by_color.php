<?php
include 'config.php';
include 'db_config.php';

// Get product ID and selected color from query parameters
$product_id = $_GET['product_id'] ?? 0;
$selected_color = $_GET['color'] ?? '';

if (!$product_id || !$selected_color) {
    die("Invalid product or color selection.");
}

// Fetch the product's name based on the current product_id
$query = "SELECT product_name, product_size FROM products WHERE product_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    $product_name = $product['product_name'];

    // Extract sizes if available
    $sizes = !empty($product['product_size']) ? explode(',', $product['product_size']) : [];
} else {
    die("Product not found.");
}

// Fetch product details with the same name and matching color
$query = "SELECT * FROM products WHERE product_name = ? AND product_color = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'ss', $product_name, $selected_color);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);

    $product_name = $product['product_name'];
    $product_price = $product['product_price'];
    $product_stock = $product['product_stock'];
    $product_sizes = $product['product_size']; // Already split into $sizes above
    $product_description = $product['product_description'];
    $product_image = $product['product_image'];
    $extra_images = !empty($product['extra_images']) ? explode(',', $product['extra_images']) : [];
    $available_colors = $product['av_colors'];
} else {
    die("No product found for the selected color.");
}
?>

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
  <meta charset='UTF-8' />
  <meta name='viewport' content='width=device-width, initial-scale=1.0' />
  <?php
  $title = "$product_name";
  ?>
  <title><?php echo $title; ?></title>

  <link rel='stylesheet' href='Product1.css?v=<?= $version ?>'>
  <script src='cartNumber.js?v=<?= $version ?>'></script>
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
        <div class='icons'>
            <a href='profile.php' class='icon'><img src='img/Account.png' alt='Profile' /></a>
            <a href='shoppingcart.php' class='icon'><img src='img/Cart.png' alt='Cart' /></a>
            <span class='cartnumber'>0</span>
        </div>
    </header>

    <main>
    <section class="product-detail">
            <div class="product-container">
                <!-- Product Image Slider -->
                <div class="product-image-slider">
                    <button class="prev-btn" onclick="prevImage()">❮</button>
                    <img id="main-image" src="uploads/<?php echo htmlspecialchars($product_image); ?>" alt="<?php echo htmlspecialchars($product_name); ?>">
                    <button class="next-btn" onclick="nextImage()">❯</button>
                    <div class="slider-dots">
                        <?php
                        $image_count = !empty($extra_images) ? count($extra_images) : 0;
                        for ($i = 0; $i <= $image_count; $i++) {
                            echo "<span class='dot' onclick='currentImage($i)'></span>";
                        }
                        ?>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="product-info">
                    <h1><?php echo htmlspecialchars($product_name); ?></h1>
                    <p>
                        <?php if ($product_stock > 0): ?>
                            <p class="stock-status" style="color: green;">In Stock</p>
                        <?php else: ?>
                            <p class="stock-status" style="color: red;">Out of Stock</p>
                        <?php endif; ?>
                    </p>
                    <p class="price">&#x20b9; <?php echo number_format($product_price, 2); ?></p>

                    <!-- Color Options -->
                    <?php
                    if (!empty($available_colors) && is_string($available_colors)) {
                        $colors = explode(',', $available_colors);
                    } else {
                        $colors = [];
                    }

                    if (!empty($colors)) {
                        echo '<label for="colors">Select Color:</label>';
                        echo '<div class="color-container">';
                        foreach ($colors as $color) {
                            echo "<a href='product_detail_by_color.php?product_id=" . urlencode($product['product_id']) . "&color=" . urlencode(trim($color)) . "'>";
                            echo "<button class='color-button' style='background-color: $color'></button>";
                            echo "</a>";
                        }
                        echo '</div>';
                    }
                    ?>

                    <!-- Size Selection -->
                    <form method="POST" action="add_to_cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

                        <!-- Size Selection -->
                        <select name="size" id="size" required>
                            <option value="" disabled selected>Select Size</option>
                            <?php foreach ($sizes as $size): ?>
                                <option value="<?php echo htmlspecialchars(trim($size)); ?>">UK <?php echo htmlspecialchars(trim($size)); ?></option>
                            <?php endforeach; ?>
                        </select><br>

                        <!-- Color Selection -->
                        <input type="hidden" name="color" value="<?php echo htmlspecialchars(trim($selected_color)); ?>">

                        <!-- Add to Cart Button -->
                        <button type="submit" class="add-to-cart">Add to Cart</button>
                    </form>

                    <p class="description">
                        <?php echo htmlspecialchars($product_description); ?>
                    </p>
                    <ul>
                        <li>Colour Shown: <?php echo htmlspecialchars($selected_color); ?></li>
                        <li>Country of origin: India</li>
                    </ul>
                    <dl style="font-size: 1.08em; font-family: 'Questrial', sans-serif; color: #1c1c1c; margin-left:5px;">Shipping and Returns:
            <dd style="margin-top:20px;">
              Free return on all qualifying orders within 14 days of your order delivery date. Visit our Return Policy for more information.
              For any queries, please contact Customer Service on email at support@bedrock.com, or send us a "Hi" on Whatsapp at 9664831277.
            </dd>
          </dl>
                </div>
            </div>
        </section>
    </main>
    <div class="reviews-container">
    <div class="review-form">
      <h2>Write a Review</h2>
      <form action="add_reviews.php?product_id=<?php echo $product_id; ?>" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
        <label for="customer_name">Your Name:</label>
        <input type="text" id="customer_name" name="customer_name" placeholder="Enter your name" required>

        <label for="rating">Rating:</label>
        <select id="rating" name="rating" required>
          <option value="5">5 - Excellent</option>
          <option value="4">4 - Very Good</option>
          <option value="3">3 - Good</option>
          <option value="2">2 - Fair</option>
          <option value="1">1 - Poor</option>
        </select>

        <label for="review_text">Your Review:</label>
        <textarea id="review_text" name="review_text" rows="4" placeholder="Write your review here..." required></textarea>

        <button type="submit">Submit Review</button>
      </form>

    </div>
    <div class="reviews-display">
      <h2>Customer Says</h2>

      <?php
      include 'db_config.php'; // Database connection

      // Get the product_id from the URL
      $product_id = $_GET['product_id'] ?? null;

      if ($product_id) {
        // SQL query to fetch reviews with customer name
        $query = "SELECT r.customer_name, r.rating, r.review_text, r.created_at 
    FROM reviews r 
    JOIN users u ON r.user_id = u.user_id 
    WHERE r.product_id = ? 
    ORDER BY r.created_at DESC";

        $stmt = mysqli_prepare($conn, $query);
        if ($stmt) {
          mysqli_stmt_bind_param($stmt, "i", $product_id);
          mysqli_stmt_execute($stmt);
          $result = mysqli_stmt_get_result($stmt);

          if (mysqli_num_rows($result) > 0) {
            while ($review = mysqli_fetch_assoc($result)) {
              echo "<div class='review'>";
              echo "<h3>" . htmlspecialchars($review['customer_name']) . "</h3>";
              echo "<p>";
              for ($i = 1; $i <= 5; $i++) {
                echo $i <= $review['rating'] ? '⭐' : '☆';
              }
              echo "</p>";
              echo "<p>" . htmlspecialchars($review['review_text']) . "</p>";
              echo "<small>Reviewed on: " . date('F d, Y', strtotime($review['created_at'])) . "</small>";
              echo "</div><hr>";
            }
          } else {
            echo "<p>No reviews yet. Be the first to leave a review!</p>";
          }
          mysqli_stmt_close($stmt);
        }
      } else {
        echo "<p>Invalid product ID.</p>";
      }
      ?>
    </div>
  </div>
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

    </footer>

    <script>
        const images = [
            <?php
            // Build the `images` array with main and extra images
            $image_array = [];
            if (!empty($product_image)) {
                $image_array[] = '"uploads/' . htmlspecialchars($product_image) . '"';
            }
            if (!empty($extra_images)) {
                foreach ($extra_images as $extra_image) {
                    $image_array[] = '"uploads/' . htmlspecialchars($extra_image) . '"';
                }
            }
            echo implode(',', $image_array);
            ?>
        ];

        let currentIndex = 0;

        function showImage(index) {
            const mainImage = document.getElementById('main-image');
            const dots = document.querySelectorAll('.dot');

            if (!images[index]) return;

            mainImage.style.opacity = 0;
            setTimeout(() => {
                mainImage.src = images[index];
                mainImage.style.opacity = 1;
            }, 300);

            dots.forEach((dot, i) => {
                dot.classList.remove('active');
                if (i === index) dot.classList.add('active');
            });
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
        }

        function currentImage(index) {
            currentIndex = index;
            showImage(currentIndex);
        }

        document.addEventListener('DOMContentLoaded', () => showImage(currentIndex));
    </script>

</body>

</html>
