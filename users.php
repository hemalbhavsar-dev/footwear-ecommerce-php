<?php
include 'db_config.php'; 

$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
if (isset($_GET['message'])) {
    echo "<p class='success-message' style='text-align: center';>" . htmlspecialchars($_GET['message']) . "</p>";
}
if (isset($_GET['error'])) {
    echo "<p class='error-message' style='text-align: center';>" . htmlspecialchars($_GET['error']) . "</p>";
}
?>
<?php

?>

<?php include 'config.php'; ?>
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
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link rel="stylesheet" href="users.css?v=<?= $version ?>">
    <script src="admin.js"></script>
    <title>Manage Users</title>
</head>

<body>


    <header class='navbar'>
        <div class='logo'>BEDROCK</div>
        <nav>
            <ul class="nav-links">
                <li><a href="admin.php">DASHBOARD</a></li>
                <li><a href="orders.php">ORDERS</a></li>
                <li>
                    <a href="categories.php">CATEGORIES</a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="admin-main">

        <div class="user-section">
            <p style="font-size:30px; font-family: Poppins;">CURRENT USERS</p>
            <table class="user-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        // all rows and display each user
                        while ($user = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>" . $user['user_id'] . "</td>
                                    <td>" . $user['first_name'] . " " . $user['last_name'] . "</td>
                                    <td>" . $user['email'] . "</td>
                                    <td>" . $user['phone_number'] . "</td>
                                    <td>
                                    <form method='POST' action='delete_user.php' onsubmit='return confirm(\"Are you sure you want to delete this user?\")'>
                                    <input type='hidden' name='user_id' value='" . $user['user_id'] . "'>
                                    <button type='submit' class='action-btn delete-btn'>Delete</button>
                                    </form>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No users found</td></tr>";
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

</html>