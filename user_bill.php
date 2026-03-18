<?php
@include 'config.php';

if (!isset($_GET['order_id'])) {
    die("Order ID is missing!");
}

$order_id = $_GET['order_id'];

// Fetch order details from the database
$order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE id = '$order_id'") or die('query failed');
if (mysqli_num_rows($order_query) == 0) {
    die("Order not found!");
}

$order = mysqli_fetch_assoc($order_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Bill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <section class="bill">
    <h1 style=" text-align: center;
    margin-top: 20px;
    font-weight: bold;
    color: #333;">Thank You for Your Order!</h1>
    <h2>Flowsun Flower</h2>
    <h2><?php echo htmlspecialchars($order['name']); ?>'s Order Bill</h2>

   <!-- <div class="box-container"  style="margin-top:50px;"> -->
    
    <div class="bill-details">
        <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
        <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
        <p><strong>Contact:</strong> <?php echo htmlspecialchars($order['number']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['method']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        <p><strong>Order Date:</strong> <?php echo htmlspecialchars($order['placed_on']); ?></p>
        <p><strong>Products Ordered:</strong> <?php echo htmlspecialchars($order['total_products']); ?></p>
        <p><strong>Total Price:</strong> ₹<?php echo number_format($order['total_price'], 2); ?></p>
    </div>
    <p class="thank-you" style=" text-align: center;
    margin-top: 20px;
    font-weight: bold;
    color: #333; font-size: 2rem;">Thank you for shopping with us!</p>
<!-- </div> -->
</section>
</body>
</html>
