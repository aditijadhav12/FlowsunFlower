<?php
@include 'config.php'; // Ensure the correct path to config.php
session_start();

if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM admin WHERE name = '$name'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: admin_dashboard.php');
            exit();
        } else {
            echo "<script>alert('Incorrect password!');</script>";
        }
    } else {
        echo "<script>alert('Admin name not found!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section class="form-container">
        <form action="" method="post">
            <h3>Admin Login</h3>
            <input type="text" name="name" class="box" placeholder="Enter admin name" required>
            <input type="password" name="password" class="box" placeholder="Enter password" required>
            <input type="submit" class="btn" name="submit" value="Login" style="background-color:#74265f">
        </form>
    </section>
</body>
</html>
