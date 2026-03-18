<?php

@include 'config.php';
session_start();

// Ensure the user is logged in
$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
   header('location:user_login.php');
   exit();  // Always call exit after header redirection
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Your Orders</title>

   <!-- Font Awesome CDN Link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS File Link -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php @include 'user_header.php'; ?>

<!-- Placed Orders Section -->
<section class="placed-orders">
    <h1 class="title" style="font-size:3rem;text-transform:capitalize;margin-top:50px; text-align:center;">Placed Orders</h1>

    <div class="box-container">
        <?php
        // Fetch orders for the logged-in user
        $select_orders = mysqli_query($conn, "SELECT * FROM `orders` WHERE user_id = '$user_id'") or die('Query failed');

        if (mysqli_num_rows($select_orders) > 0) {
            // Loop through each order and display order details
            while ($fetch_orders = mysqli_fetch_assoc($select_orders)) {
        ?>
        <div class="box">
            <!-- Displaying order details -->
            <p>Placed on: <span>
                <?php 
                // Ensure the date is valid before formatting
                echo !empty($fetch_orders['placed_on']) ? date('d M Y', strtotime($fetch_orders['placed_on'])) : 'Invalid Date'; 
                ?>
            </span></p>
            <p>Name: <span><?php echo htmlspecialchars($fetch_orders['name']); ?></span></p>
            <p>Number: <span><?php echo htmlspecialchars($fetch_orders['number']); ?></span></p>
            <p>Email: <span><?php echo htmlspecialchars($fetch_orders['email']); ?></span></p>
            <p>Address: <span><?php echo htmlspecialchars($fetch_orders['address']); ?></span></p>
            <p>Payment Method: <span><?php echo htmlspecialchars($fetch_orders['method']); ?></span></p>
            <p>Your Orders: <span><?php echo htmlspecialchars($fetch_orders['total_products']); ?></span></p>
            <p>Total Price: <span>$<?php echo number_format($fetch_orders['total_price'], 2); ?>/-</span></p>
            <p>Payment Status: <span style="color:<?php echo ($fetch_orders['payment_status'] == 'pending') ? 'tomato' : 'green'; ?>">
                <?php echo htmlspecialchars($fetch_orders['payment_status']); ?></span></p>
        </div>
        <?php
            }
        } else {
            // No orders placed yet
            echo '<p class="empty">No orders placed yet!</p>';
        }
        ?>
    </div>
</section>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
