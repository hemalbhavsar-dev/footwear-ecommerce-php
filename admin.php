<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="admin.css?v=<?= $version ?>">
  <script src="admin.js"></script>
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
  <title>Admin Panel</title>

</head>

<body>
  <?php
  include 'db_config.php';

  // Query to get the total number of users
  $query = "SELECT COUNT(*) AS total_users FROM users";
  $result = mysqli_query($conn, $query);
  $row = mysqli_fetch_assoc($result);
  $total_users = $row['total_users'];

  // Query to count total products
  $query = "SELECT COUNT(*) AS total_products FROM products";
  $result = mysqli_query($conn, $query);
  $row = mysqli_fetch_assoc($result);
  $total_products = $row['total_products'];

  // Display success message based on action
  if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status == 'insert') {
      echo '<div class="success-message">Product added successfully!</div>';
    } elseif ($status == 'update') {
      echo '<div class="success-message">Product updated successfully!</div>';
    } elseif ($status == 'delete') {
      echo '<div class="success-message">Product deleted successfully!</div>';
    }
  }
  $query = "SELECT COUNT(*) AS total_orders FROM orders";
  $result = mysqli_query($conn, $query);

  if (!$result) {
    die("Query failed: " . mysqli_error($conn));
  } else {
    $row = mysqli_fetch_assoc($result);
  }

  ?>

  <header class="navbar">
    <div class="logo">BEDROCK Admin</div>
    <nav>
      <ul class="nav-links">
        <li class="inventory"><a href="#current-products">INVENTORY</a></li>
        <li><a href="categories.php">CATEGORIES</a></li>
        <li><a href="orders.php">ORDERS</a></li>
        <li><a href="users.php">USERS</a></li>
        <li><a href="login.php" class="logout-btn" style="color: white;">LOGOUT</a></li>
      </ul>
    </nav>
  </header>

  <main class="admin-main">
    <section id="dashboard">
      <div class="dashboard-summary">
        <div class="summary-card">
          <h2>TOTAL PRODUCTS</h2>
          <p id="total-products"><?php echo $total_products; ?></p>
        </div>

        <div class="summary-card">
          <h2>TOTAL ORDERS</h2>
          <p id="total-orders"><?php echo $row['total_orders']; ?></p>
        </div>
        <div class="summary-card">
          <h2>TOTAL USERS</h2>
          <p id="total-users"><?php echo $total_users; ?></p>
        </div>
      </div>
    </section>

    <section id="manage-products">
      <h1>MANAGE &nbsp;&nbsp; PRODUCTS</h1>

      <!-- Insert Product Section -->
      <div class="insert-product">
        <h2>ADD NEW PRODUCTS</h2>
        <form action="add_product.php" method="post" class="product-form" enctype="multipart/form-data">
          <div class="form-group">
            <label for="product-name">Product Name:</label>
            <input type="text" id="product-name" name="product_name" placeholder="Enter product name" required>
          </div>

          <div class="form-group">
            <label for="product-price">Price (₹):</label>
            <input type="number" id="product-price" name="product_price" placeholder="Enter price" required>
          </div>
          <div class="form-group">
            <label for="product-brand">Brand:</label>
            <input type="text" id="product-brand" name="product_brand" placeholder="Enter brand name" required>
          </div>
          <div class="form-group">
            <label for="product-description">Product Description:</label>
            <textarea id="product-description" name="product_description" placeholder="Enter Product Description" required></textarea>
          </div>

          <div class="form-group">
            <label for="product-category">Product Category:</label>
            <select id="product-category" name="product_category" required>
              <option value="" disabled selected>Select category</option>
              <?php
              $sql = "SELECT * FROM categories";
              $result = mysqli_query($conn, $sql);
              if ($result && mysqli_num_rows($result) > 0) {
                while ($category = mysqli_fetch_assoc($result)) {
                  echo "<option value='" . htmlspecialchars($category['category_id']) . "'>" . htmlspecialchars($category['name']) . "</option>";
                }
              } else {
                echo "<option value='' disabled>No categories available</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label for="product-type">Product Type:</label>
            <select id="product-type" name="product_type" required>
              <option value="" disabled selected>Select Product Type</option>
              <?php
              include 'db_config.php';  // Ensure database connection

              // Fetch unique product types using GROUP BY
              $sql = "SELECT name FROM product_type GROUP BY name";
              $result = mysqli_query($conn, $sql);

              $productTypes = []; // Array to store unique product names
              if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  $name = trim($row['name']); // Ensure no leading/trailing spaces
                  if (!in_array($name, $productTypes)) { // Prevent duplicates
                    $productTypes[] = $name;
                    echo '<option value="' . htmlspecialchars($name) . '">' . htmlspecialchars($name) . '</option>';
                  }
                }
              } else {
                echo '<option value="">No product types available</option>';
              }
              ?>
            </select>



          </div>

          <div class="form-group">
            <label for="product-color">Product Color:</label>
            <input type="text" id="product-color" name="product_color" placeholder="Enter Product Color" required>
          </div>

          <div class="form-group">
            <label for="av_colors" style="margin-bottom:30px;">Available color:</label>
            <input type="checkbox" name="av_colors[]" value="Black">Black
            <input type="checkbox" name="av_colors[]" value="White">White
            <input type="checkbox" name="av_colors[]" value="Blue">Blue
            <input type="checkbox" name="av_colors[]" value="Green">Green
            <input type="checkbox" name="av_colors[]" value="Red">Red
            <input type="checkbox" name="av_colors[]" value="Pink">Pink
            <input type="checkbox" name="av_colors[]" value="Violet">Violet
          </div>

          <div class="form-group">
            <label for="product-stock">Stock:</label>
            <input type="number" id="product-stock" name="product_stock" placeholder="Enter Stock Quantity" required>
          </div>

          <div class="form-group">
            <label for="product_size"  style="margin-bottom:30px;">Select Sizes:</label>
            <input type="checkbox" name="product_size[]" value="6">6
            <input type="checkbox" name="product_size[]" value="7">7
            <input type="checkbox" name="product_size[]" value="8">8
            <input type="checkbox" name="product_size[]" value="9">9
            <input type="checkbox" name="product_size[]" value="10">10
            <input type="checkbox" name="product_size[]" value="11">11
          </div>

          <div class="form-group">
            <label for="product-image">Main image & Extra images:</label>
            <input type="file" name="product_image"> <!-- For the main image -->
            <input type="file" name="extra_images[]" multiple> <!-- For extra images -->
          </div>
          <div class="form-group">
            <label for="display-page">Display Page:</label>
            <select id="display-page" name="display_page" required>
              <option value="" disabled selected>Select Display Page</option>
              <option value="Homepage">Homepage</option>
              <option value="New Arrivals">New Arrivals</option>
              <option value="Both">Both</option>
              <option value="Hidden">Hidden</option>
            </select>
          </div>

          <button name="submit" class="add-product-btn">Add Product</button>
        </form>
      </div>

      <!-- Current Products Table -->
      <div class="product-section" id="current-products">
        <h2 class="table-header">CURRENT PRODUCTS</h2>
        <table class="product-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Product Name</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Image</th>
              <th>Display Page</th> <!-- New Column -->
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM products";
            $result = mysqli_query($conn, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
              while ($product = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($product['product_id']) . "</td>";
                echo "<td>" . htmlspecialchars($product['product_name']) . "</td>";
                echo "<td>&#x20b9; " . htmlspecialchars($product['product_price']) . "</td>";
                echo "<td>" . htmlspecialchars($product['product_stock']) . "</td>";
                echo "<td><img src='uploads/" . htmlspecialchars($product['product_image']) . "' alt='" . htmlspecialchars($product['product_name']) . "' class='product-img'></td>";
                echo "<td>" . htmlspecialchars($product['display_page']) . "</td>"; // New Field
                echo "<td>
              <a href='update_product.php?product_id=" . $product['product_id'] . "' class='action-btn update-btn'>Update</a>
              <a href='delete_product.php?product_id=" . $product['product_id'] . "' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a>
            </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='7'>No products found</td></tr>";
            }
            ?>
          </tbody>

        </table>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 BedRock Footwear Admin Panel</p>
  </footer>
</body>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const inventory = document.querySelector('.inventory');
    const featuredProductsSection = document.getElementById('current-products');

    inventory.addEventListener('click', () => {
      // Smoothly scroll to the "Featured Products" section
      featuredProductsSection.scrollIntoView({
        behavior: 'slow'
      });
    });
  });
</script>

</html>