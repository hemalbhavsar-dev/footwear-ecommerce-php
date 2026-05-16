<?php
include 'db_config.php';  // Include your database configuration file

$error_message = ''; // Initialize the error message variable

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone_number = trim($_POST['phone_number']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $user_type = $_POST['user_type'];
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate that all fields are filled
    if (empty($first_name) || empty($last_name) || empty($phone_number) || empty($address) || empty($city) || empty($email) || empty($password)) {
        $error_message = "All fields are required.";
    } elseif (!preg_match('/^\d{10}$/', $phone_number)) {
        // Validate that the phone number is 10 digits
        $error_message = "Phone number must be 10 digits.";
    } else {
        // Check if the email already exists in the database
        $sql_check = "SELECT email FROM users WHERE email = ?";
        if ($stmt_check = mysqli_prepare($conn, $sql_check)) {
            mysqli_stmt_bind_param($stmt_check, "s", $email);
            mysqli_stmt_execute($stmt_check);
            mysqli_stmt_store_result($stmt_check);

            if (mysqli_stmt_num_rows($stmt_check) > 0) {
                $error_message = "Email is already taken, please choose another one.";
            } else {
                // Hash the password before storing it
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert the data into the database
                $sql_insert = "INSERT INTO users (first_name, last_name, phone_number, address, city, user_type, email, password) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                if ($stmt_insert = mysqli_prepare($conn, $sql_insert)) {
                    // Bind the parameters to the query
                    mysqli_stmt_bind_param($stmt_insert, "ssssssss", $first_name, $last_name, $phone_number, $address, $city, $user_type, $email, $hashed_password);

                    // Execute the query
                    if (mysqli_stmt_execute($stmt_insert)) {
                        // Registration successful, redirect
                        header('location: homepage.php');
                        exit; // Ensure to stop script execution after redirection
                    } else {
                        $error_message = "Error: " . mysqli_error($conn);
                    }

                    // Close the prepared statement
                    mysqli_stmt_close($stmt_insert);
                }
            }

            // Close the prepared statement for email check
            mysqli_stmt_close($stmt_check);
        }
    }

    // Close the database connection
    mysqli_close($conn);
}
?>
