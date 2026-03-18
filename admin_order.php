<?php
@include 'config.php';
session_start();

// Ensure the user is logged in as an admin
if (!isset($_SESSION['admin_id'])) {
    header('location:admin_login.php');
    exit(); // Prevent further execution
}

// Handle Update Payment Status
if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $update_payment = $_POST['update_payment'];

    // Ensure values are sanitized
    $order_id = mysqli_real_escape_string($conn, $order_id);
    $update_payment = mysqli_real_escape_string($conn, $update_payment);

    // Update the payment status in the database
    $update_query = "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_id'";
    $update_result = mysqli_query($conn, $update_query);

    if ($update_result) {
        // Redirect back to the page after update
        header('location:admin_order.php');
        exit(); // Prevent further execution
    } else {
        echo 'Update failed. Please try again.';
    }
}

// Handle Order Deletion
if (isset($_GET['delete'])) {
   $delete_id = (int) $_GET['delete']; // Ensure the delete ID is an integer

   if ($delete_id > 0) {
       // Delete the order from the database
       $delete_query = "DELETE FROM `orders` WHERE id = '$delete_id'";
       $delete_result = mysqli_query($conn, $delete_query);

       if ($delete_result) {
           // Redirect back to the page after deletion
           header('location:admin_order.php');
           exit(); // Prevent further execution
       } else {
           echo 'Error: Could not delete the order. ' . mysqli_error($conn);
       }
   } else {
       echo 'Invalid order ID.';
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>

   <!-- Font Awesome CDN Link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom Admin CSS File Link -->
   <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="placed-orders">
   <h1 class="title">Placed Orders</h1>

   <table class="responsive-table">
      <thead>
         <tr>
            <th>User ID</th>
            <th>Placed On</th>
            <th>Name</th>
            <th>Number</th>
            <th>Email</th>
            <th>Address</th>
            <th>Total Products</th>
            <th>Total Price</th>
            <th>Payment Method</th>
            <th>Payment Status</th>
            <th>Actions</th>
         </tr>
      </thead>
      <tbody>
         <?php
         $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('Query failed');
         if (mysqli_num_rows($select_orders) > 0) {
            while ($fetch_orders = mysqli_fetch_assoc($select_orders)) {
         ?>
         <tr>
            <td data-label="User ID"><?php echo htmlspecialchars($fetch_orders['user_id']); ?></td>
            <td data-label="Placed On"><?php echo date('d M Y', strtotime($fetch_orders['placed_on'])); ?></td>
            <td data-label="Name"><?php echo htmlspecialchars($fetch_orders['name']); ?></td>
            <td data-label="Number"><?php echo htmlspecialchars($fetch_orders['number']); ?></td>
            <td data-label="Email"><?php echo htmlspecialchars($fetch_orders['email']); ?></td>
            <td data-label="Address"><?php echo htmlspecialchars($fetch_orders['address']); ?></td>
            <td data-label="Total Products"><?php echo htmlspecialchars($fetch_orders['total_products']); ?></td>
            <td data-label="Total Price">Rs<?php echo number_format($fetch_orders['total_price'], 2); ?>/-</td>
            <td data-label="Payment Method"><?php echo htmlspecialchars($fetch_orders['method']); ?></td>
            <td data-label="Payment Status">
               <form action="" method="post" style="display: inline;">
                  <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
                  <select name="update_payment">
                     <option disabled selected><?php echo htmlspecialchars($fetch_orders['payment_status']); ?></option>
                     <option value="pending" <?php echo $fetch_orders['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                     <option value="completed" <?php echo $fetch_orders['payment_status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                  </select>
                  <input type="submit" name="update_order" value="Update" class="option-btn">
               </form>
            </td>
            <td data-label="Actions" class="action-buttons">
               <a href="admin_order.php?delete=<?php echo $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('Delete this order?');">Delete</a>
            </td>
         </tr>
         <?php
            }
         } else {
            echo '<tr><td colspan="11" style="text-align: center;">No orders placed yet!</td></tr>';
         }
         ?>
      </tbody>
   </table>
</section>

<script src="js/admin_script.js"></script>

</body>
</html>
