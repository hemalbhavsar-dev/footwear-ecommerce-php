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
  <link rel='stylesheet' href='register.css?v=<?=$version?>'>
    <title>Register Here</title>
</head>
<body>
<?php
include 'register_master.php'; // Include PHP validation logic here
?>
    <div class='welcome'>
        <h1>Welcome To<br><u>BedRock</u></h1>
    </div>
    <div class='container'>
        <div class='form-container'>
            <!-- Registration Form -->
            <form id='register-form' class='form' method="post" action="register.php">
                <h2>Register</h2>
                <label for='register-name'>First Name:</label>
                <input type='text' name='first_name' placeholder='Enter your first name' value="<?php echo isset($first_name) ? $first_name : ''; ?>" required>

                <label for='register-name'>Last Name:</label>
                <input type='text' name='last_name' placeholder='Enter your last name' value="<?php echo isset($last_name) ? $last_name : ''; ?>" required>

                <label for='register-name'>Phone Number:</label>
                <input type='text' name='phone_number' placeholder='Enter your phone number' value="<?php echo isset($phone_number) ? $phone_number : ''; ?>" required>
                
                <?php
                // Only display error message if it's set (i.e., form was submitted and validation failed)
                if (!empty($error_message)) {
                    echo "<div class='error-message' style='color: red;'>$error_message</div>";
                }
                ?>


                <label for='register-name'>Address:</label>
                <input type='text' name='address' placeholder='Enter your address' value="<?php echo isset($address) ? $address : ''; ?>" required>

                <label for='register-name'>City:</label>
                <input type='text' name='city' placeholder='Enter your city' value="<?php echo isset($city) ? $city : ''; ?>" required>

                <label>Role:</label>
                <select name='user_type'>
                    <option value='user' <?php echo isset($user_type) && $user_type == 'user' ? 'selected' : ''; ?>>User</option>
                    <option value='admin' <?php echo isset($user_type) && $user_type == 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>

                <label for='register-email'>Email:</label>
                <input type='email' name="email" placeholder='Enter your email' value="<?php echo isset($email) ? $email : ''; ?>" required>

                <label for='register-password'>Password:</label>
                <input type='password' name="password" placeholder='Create a password' required>

                <button type='submit' class='btn'>Register</button>
                <p class='toggle-text'>Already have an account? <a href='login.php'>Login here</a></p>
            </form>
        </div>
        <a href="homepage.php"><button type='submit' class='btn'>Back</button></a>
    </div>
</body>
</html>