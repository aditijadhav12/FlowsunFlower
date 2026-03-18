<?php
@include 'config.php';
session_start();

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if the email already exists
    $checkQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Email already exists!');</script>";
    } else {
        // Hash the password before storing it
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user into the database
        $insertQuery = "INSERT INTO users (email, password) VALUES ('$email', '$hashedPassword')";
        if (mysqli_query($conn, $insertQuery)) {
            echo "<script>alert('Registration successful!');</script>";
            header('Location: user_login.php');
            exit();
        } else {
            echo "<script>alert('Registration failed. Please try again!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section class="form-container">
        <form action="" method="post">
            <h3>Register Now</h3>
            <input type="email" name="email" class="box" placeholder="Enter your email" required>
            <input type="password" name="password" class="box" placeholder="Enter your password" required>
            <input type="submit" class="btn" name="submit" value="Register">
            <p>Already have an account? <a href="user_login.php">Login now</a></p>
        </form>
    </section>
</body>
</html>
