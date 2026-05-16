<?php include 'config.php';?>
<!DOCTYPE html>
<html lang='en'>
<head>
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap' rel='stylesheet'/>
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link href='https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet'/>
    <link rel='preconnect' href='https://fonts.googleapis.com' />
    <link rel='preconnect' href='https://fonts.gstatic.com' crossorigin />
    <link
      href='https://fonts.googleapis.com/css2?family=Ephesis&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Red+Rose:wght@300..700&display=swap' rel='stylesheet'/>
      <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
  <title>Contact Us</title>
  <link rel='stylesheet' href='contactus.css?v=<?= $version ?>'>
</head>
<body>
  <?php
  include'db_config.php';
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status == 'insert') {
      echo '<div class="success-message">Feedback send successfully!</div>';
    }
  }
  ?>
  <header class='navbar'>
    <div class='logo'>BedRock</div>
    <nav>
      <ul class='nav-links'>
        <li><a href='homepage.php'>HOME</a></li>
        <li><a href='new_arrivals.php'>NEW ARRIVALS</a></li>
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
        <li><a href='aboutus.php'>ABOUT US</a></li>
      </ul>
    </nav>
    <div class='icons'>
      <a href='profile.php' class='icon'><img src='img/Account.png' alt='Profile'></a>
      <a href='shoppingcart.php' class='icon'><img src='img/Cart.png' alt='Cart'></a>
      <span class='cartnumber'>0</span>
    </div>
  </header>

  <main>
    <section class='contact-us'>
      <h1>Contact Us</h1>
      <p>We'd love to hear from you! Please fill out the form below or use the contact details to reach us.</p>

      <div class='contact-container'>
        <!-- Contact Form -->
        <form class='contact-form' action='contact_process.php' method='POST'>
          <label for='name'>Your Name:</label>
          <input type='text' id='name' name='name' placeholder='Enter your name' required>

          <label for='email'>Your Email:</label>
          <input type='email' id='email' name='email' placeholder='Enter your email' required>

          <label for='subject'>Subject:</label>
          <input type='text' id='subject' name='subject' placeholder='Enter the subject' required>

          <label for='message'>Message:</label>
          <textarea id='message' name='message' rows='5' placeholder='Write your message here' required></textarea>

          <button type='submit'>Send Message</button>
        </form>

        <!-- Contact Details -->
        <div class='contact-details'>
          <h2>Contact Information</h2>
          <p><strong>Email:</strong><a href="mailto:bedrockfootwear@gmail.com">bedrockfootwear@gmail.com</a></p>
          <p><strong>Phone:</strong>&nbsp; +91 96648 31277</p>
          <p><strong>Address:</strong>&nbsp; 123, BedRock, Ahmedabad, India</p>

          <h3>Follow Us:</h3>
          <div class='social-icons'>
            <a href='#'><img src='img/facebook.png' alt='Facebook'></a>
            <a href='#'><img src='img/twitter.png' alt='Twitter'></a>
            <a href='https://www.instagram.com/hemal__bhavsar/'><img src='img/insta1.jpeg' alt='Instagram'></a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 Bedrock Footwear. All Rights Reserved.</p>
</footer>
</body>
</html>
