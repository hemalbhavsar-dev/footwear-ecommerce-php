<?php include 'config.php';?>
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
  <title>Login </title>
  <link rel='stylesheet' href='login.css?v=<?=$version?>'>
</head>
<body>
<?php
session_start(); // Start the session to access session variables

// Get the error message from the session if it exists
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';

// Clear the error message from the session after it's displayed
unset($_SESSION['error_message']);
?>
    <div class='welcome'>
        <h1>Welcome Back<br><u>BedRock</u></h1>
    </div>
    
    <div class='container'>
        <div class='form-container'>
            <!-- Login Form -->
            <form method='post' action='login_master.php'>
                <h2>Login</h2>

                <!-- Display error message if any -->
                <label for='login-email'>Email:</label>
                <input type='email' name='email' placeholder='Enter your email' required>
                
                <label for='login-password'>Password:</label>
                <input type='password' name='password' placeholder='Enter your password' required>

                <?php if ($error_message): ?>
                    <p class="error"><?php echo $error_message; ?></p>
                <?php endif; ?>
                
                <label>Role:</label>
                <select name='user_type'>
                    <option value='user' name='user'>User</option>
                    <option value='admin' name='admin'>Admin</option>
                </select>
              
                <button name='submit' class='btn'>Login</button>
                
                <p class='toggle-text'>Don't have an account? <a href='register.php'>Register here</a></p>
            </form>
        </div>
        <a href="homepage.php"><button type='submit' class='btn'>Back</button></a>
    </div>
</body>
</html>