<?php
session_start(); 

include 'db_config.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data and sanitize the inputs
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $user_type = $_POST['user_type']; // User type selected in the form

    // Validation
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "Email and password are required.";
        header('Location: login.php');
        exit;
    }

    $sql = "SELECT user_id, email, password, user_type FROM users WHERE email = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $db_id, $db_email, $db_password, $db_user_type);

        if (mysqli_stmt_fetch($stmt)) {
            // Password verification
            if (password_verify($password, $db_password)) {
                // Check if the selected user type matches the database value
                if ($user_type === $db_user_type) {
                    // Store user session
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $db_id;
                    $_SESSION['user_email'] = $db_email;
                    $_SESSION['user_type'] = $db_user_type;

                    // Redirect based on user type
                    if ($db_user_type == 'admin') {
                        header('Location: admin.php');
                    } else {
                        header('Location: homepage.php');
                    }
                    exit;
                } else {
                    $_SESSION['error_message'] = "User type does not match.";
                }
            } else {
                $_SESSION['error_message'] = "Incorrect password."; 
            }
        } else {
            $_SESSION['error_message'] = "No account found with that email."; 
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error_message'] = "Database error: " . mysqli_error($conn); 
    }

    mysqli_close($conn);
    // Redirect back to the login page to display the error
    header('Location: login.php');
    exit;
}
?>
