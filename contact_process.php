<?php
include 'db_config.php'; // Include the database configuration

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize the user input to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert the data into the contactus table
    $sql = "INSERT INTO contactus (name, email, message) VALUES (?, ?, ?)";

    // Prepare the statement to prevent SQL injection
    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind parameters to the SQL query
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            header('Location: contactus.php?status=insert');
            echo "Your message has been sent successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error: Could not prepare the query.";
    }
}

// Close the database connection
mysqli_close($conn);
?>
