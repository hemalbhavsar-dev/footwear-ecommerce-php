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
    <title>Manage Categories</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        .navbar {
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background-color: #000000;
    color: white;
    height: 30px;
}

.logo {
    font-size: 1.6em;
    font-weight: 400;
    font-family: 'Red Rose', serif;

}
    .nav-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 20px;
        margin-left: 210px;
    }

    .nav-links li {
        position: relative;
    }

    .nav-links a {
        text-decoration: none;
        font-family: 'Montserrat', sans-serif;
        font-weight: 350;
        font-size: 0.8em;
        color: #ffffff;
        padding: 8px 12px;
        display: inline-block;
    }
    .nav-links a:hover {
        color: #758d71;
    }
        .container {
            max-width: 800px;
            margin: 0 auto;
            margin-top: 20px;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: -15px;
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

        .btn {
            padding: 10px 15px;
            color: #fff;
            background-color:rgb(0, 0, 0);
            font-family: "Poppins"; 
            border: none;
            height: 40px;
            width: 80px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-danger {
            background-color:rgb(232, 0, 0);
            font-family: "Poppins"; 
        }

        .btn:hover {
            opacity: 0.9;
        }

        table {
            width: 100%;
            font-family: "Poppins"; 
            border-collapse: collapse;
            margin-top: 40px;
        }

        table th,
        table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #f4f4f4;
        }

        .actions button {
            margin-right: 5px;
        }
        .success-message {
    color: rgb(255, 255, 255);
    font-size: 18px;
    text-align: center;
    border-radius: 5px;
    font-family: "Poppins";
    background-color: #179238;
    padding: 10px;
    height: 27px;
    margin-bottom: 20px;
    z-index: 1000;
    opacity: 1;
    animation: fadeOut 1s ease-in-out forwards;
}

/* Define the fadeOut animation */
@keyframes fadeOut {
    0% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        opacity: 0;
        display: none;
    }
}
    </style>
</head>

<body>
    <?php
    include 'db_config.php';

    if (isset($_GET['status'])) {
        $status = $_GET['status'];
        if ($status == 'insert') {
            echo '<div class="success-message">Category added successfully!</div>';
        } elseif ($status == 'update') {
            echo '<div class="success-message">Category updated successfully!</div>';
        } elseif ($status == 'delete') {
            echo '<div class="success-message"x>Category deleted successfully!</div>';
        }
    }
    
      ?>

<header class='navbar'>
        <div class='logo'>BEDROCK Admin</div>
        <nav>
            <ul class="nav-links">
                <li><a href="admin.php">DASHBOARD</a></li>
                <li><a href="orders.php">ORDERS</a></li>
                <li>
                    <a href="users.php">USERS</a>
                </li>
            </ul>
        </nav>
    </header>
    <div class="container">
        <h1>Manage Categories</h1>
        <form action="add_category.php" method="POST">
            <div class="form-group">
                <label for="category-name">Category Name</label>
                <input type="text" id="category-name" name="category_name" placeholder="Enter category name" required>
            </div>
            <button type="submit" name="submit" class="btn" style="width: 130px ;">Add Category</button>
            
        </form>

        <!-- categories Table -->
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'db_config.php';
                $sql = "SELECT * FROM categories";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    while ($rows = mysqli_fetch_array($result)) {
                        echo "<tr>
                            <td>" . $rows['category_id'] . "</td>
                            <td>" . $rows['name'] . "</td>
                            <td class='actions'>
                                <form action='edit_categories.php' method='GET' style='display:inline;'>
                                    <input type='hidden' name='id' value='" . $rows['category_id'] . "'>
                                    <button type='submit' class='btn'>Edit</button>
                                </form>
                                <form action='delete_category.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='category_id' value='" . $rows['category_id'] . "'>
                                    <button type='submit' class='btn btn-danger'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>
