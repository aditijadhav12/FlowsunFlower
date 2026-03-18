<?php
// Include configuration file for database connection
@include 'config.php';

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    echo "<p>User not logged in. Redirecting to login page...</p>";
    header('refresh:3;url=user_login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user_email'];

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flowsun Flower</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Link to your CSS file -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- For icons -->
</head>
<body>
<header class="header">
    <div class="flex">
        <a href="home.php" class="logo">Flowsun Flower</a>

        <nav class="navbar">
            <ul>
                <li><a href="User_home.php">Home</a></li>
                <li><a href="about.php" title="Scroll to bottom of the page">About Us</a></li>
                <li><a href="contact.php" title="Redirect to footer">Contact Us</a></li>
                <li><a href="Shop.php">Shop</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li>
                    <a href="#">Login</a>
                    <ul>
                        <li><a href="user_login.php">User</a></li>
                        <li><a href="admin_login.php">Admin</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="search.php" class="fas fa-search"></a>
            <div id="user-btn" class="fas fa-user"></div>

            <!-- Wishlist Count -->
            <?php
            $wishlist_query = "SELECT COUNT(*) AS count FROM `wishlist` WHERE user_id = ?";
            $stmt = $conn->prepare($wishlist_query);
            $stmt->bind_param("s", $user_id);
            $stmt->execute();
            $wishlist_result = $stmt->get_result();
            $wishlist_count = $wishlist_result->fetch_assoc()['count'] ?? 0;
            ?>
            <a href="wishlist.php"><i class="fa-regular fa-heart"></i><span>(<?php echo $wishlist_count; ?>)</span></a>

            <!-- Cart Count -->
            <?php
            $cart_query = "SELECT COUNT(*) AS count FROM `cart` WHERE user_id = ?";
            $stmt = $conn->prepare($cart_query);
            $stmt->bind_param("s", $user_id);
            $stmt->execute();
            $cart_result = $stmt->get_result();
            $cart_count = $cart_result->fetch_assoc()['count'] ?? 0;
            ?>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_count; ?>)</span></a>
        </div>

        <div class="account-box">
            <p>Username: <span><?php echo htmlspecialchars($user_id); ?></span></p>
            <p>Email: <span><?php echo htmlspecialchars($user_email); ?></span></p>
            <a href="logout.php" class="delete-btn" style="width:100%; background-color:#a832aa;color:white;font-size:2rem;padding:7px;border-radius:5px;margin:10px;">Log out</a>
        </div>
    </div>
</header>
</body>
</html>
