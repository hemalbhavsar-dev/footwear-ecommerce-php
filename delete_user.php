<?php
include 'db_config.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user ID from the form
    $user_id = intval($_POST['user_id']);

    // SQL query to delete the user
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);

    if (mysqli_stmt_execute($stmt)) {
        // Redirect back to the users page with a success message
        header("Location: users.php?message=User+deleted+successfully");
        exit;
    } else {
        // Redirect back to the users page with an error message
        header("Location: users.php?error=Error+deleting+user");
        exit;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    // Redirect if the request method is invalid
    header("Location: users.php?error=Invalid+request");
    exit;
}
?>
