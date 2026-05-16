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
    <title>BedRock</title>

  <link rel='stylesheet' href='aboutus.css?v=<?=$version?>'>
</head>
<body>
<?php ?>

  <header class='navbar'>
    <div class='logo'>BEDROCK</div>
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
      </ul>
    </nav>
    <div class='icons'>
      <a href='profile.php' class='icon'><img src='img/Account.png' alt='Profile'></a>
      <a href='shopingcart.php' class='icon'><img src='img/Cart.png' alt='Cart'></a>
      <span class='cartnumber'>0</span>
    </div>
  </header>

  <main class='about-container'>
    <section class='about-header'>

      <h1>About Us</h1>
      <p>Your Trusted Footwear Destination</p>
    </section>
    <section class='about-content'>
      <div class='about-text'>
        <h2>Who We Are</h2>
        <p>
          Welcome to BedRock, where style meets comfort. Founded in 2025, our mission is to provide high-quality footwear
          for men, women, and kids. We combine cutting-edge design with premium materials to bring you shoes that stand 
          out in both durability and aesthetics.
        </p>
        <p>
          At BedRock, we believe that the perfect pair of shoes can elevate any outfit and boost your confidence. 
          We are committed to sustainability, innovation, and customer satisfaction.
        </p>
      </div>
      <div class='about-image'>
        <img src='img/best-about-us-pages.png' alt='About Us Image'>
      </div>
    </section>

    <section class='our-values'>
      <h2>Our Values</h2>
      <div class='values-container'>
        <div class='value-item'>
          <img src='img/quality.jpg' alt='Quality'>
          <h3>Quality</h3>
          <p>We ensure every product meets the highest standards of craftsmanship.</p>
        </div>
        <div class='value-item'>
          <img src='img/responsiveness.jpg' alt='Repsonsiveness'>
          <h3>Responsiveness</h3>
          <p>We quickly respond to our customers; needs and make sure to provide helpful solutions.</p>
        </div>
        <div class='value-item'>
          <img src='img/transparency1.png' alt='Transparency'>
          <h3>Transparency</h3>
          <p>We believe in being open and honest in everything we do, building trust with our customers.</p>
        </div>
      </div>
    </section>

    <section class='team-section'>
      
      <div class='team-container'>
        <div class='team-member'>
          <img src='img/Me.jpg' alt='Team Member 1'>
          <h3>Hemal Bhavsar</h3>
          <p>Founder & CEO</p>
        </div>
    
      </div>
    </section>
  </main>

  <footer>
    
    <div class='ex'>
         <a href='contactus.php'><p class='contact'>Contact Us</p></a>
         <a href='privacy_policy.php'>
                <p class='contact'>Privacy & Policy</p>
            </a>
    </div>
    <p>&copy; 2025 BedRock Footwear. All Rights Reserved.</p>
  </footer>
 

</body>
</html>
