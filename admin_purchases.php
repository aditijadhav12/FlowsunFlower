<?php
@include 'config.php';

session_start();

// Ensure the admin is logged in
$admin_id = $_SESSION['admin_id'];
if (!isset($admin_id)) {
    die("Admin not logged in. Redirecting...");
    header('location:admin_login.php');
    exit();
}

// Query to get user purchases from the orders table
$query = "SELECT o.user_id, o.total_products AS product_name, o.total_price, o.method, u.email AS user_name
          FROM orders o
          JOIN users u ON o.user_id = u.id
          ORDER BY u.email";

// Run the query
$result = mysqli_query($conn, $query);

// Check for query errors
if (!$result) {
    die("Query Failed: " . mysqli_error($conn)); // Debugging for query issues
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Purchases</title>
    <link rel="stylesheet" href="css/admin_style.css">
    <style>
        /* table,th,tr,td{
           border:2px solid white;
           background-color:white;
           color:black;
        }
        .table-container {
    display: flex;
    justify-content: center; Centers horizontally
    align-items: center; Centers vertically
    height: 100vh; Makes container full height of viewport
} */
/* .responsive-table {
   width: 100%;
   border-collapse: collapse;
   margin: 20px 0;
   font-size: 16px;
   text-align: left;
}

.responsive-table thead tr {
   background-color: #cfcece;
}

.responsive-table th, .responsive-table td {
   padding: 12px 15px;
   border: 1px solid black;
}

.responsive-table th {
   font-weight: bold;
}

.responsive-table tbody tr:nth-child(even) {
   background-color: #f9f9f9;
}

.responsive-table tbody tr:hover {
   background-color: #c53434;
}

.action-buttons {
   display: flex;
   gap: 10px;
}

.action-buttons form {
   display: inline-block;
   margin: 0;
}

@media (max-width: 768px) {
   .responsive-table thead {
      display: none;
   }

   .responsive-table, .responsive-table tbody, .responsive-table tr, .responsive-table td {
      display: block;
      width: 100%;
   }

   .responsive-table tr {
      margin-bottom: 15px;
   }

   .responsive-table td {
      text-align: right;
      padding-left: 50%;
      position: relative;
   }

   .responsive-table td::before {
      content: attr(data-label);
      position: absolute;
      left: 0;
      width: 50%;
      padding-left: 15px;
      font-weight: bold;
      text-align: left;
   }
} */

       
        </style>
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="admin-purchases">
    <h1 style="text-align:center;font-size:2rem;">User Purchases</h1>

    <table class="responsive-table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr>
                <th>User ID</th>
                <th>User Name (Email)</th>
                <th>Product Name</th>
                <th>Total Price</th>
                <th>Payment Method</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if there are results
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>" . $row['user_id'] . "</td>
                            <td>" . htmlspecialchars($row['user_name']) . "</td>
                            <td>" . htmlspecialchars($row['product_name']) . "</td>
                            <td>Rs" . number_format($row['total_price'], 2) . "</td>
                            <td>" . htmlspecialchars($row['method']) . "</td>
                          </tr>";
                }
            } else {
                echo '<tr><td colspan="5">No purchase data available</td></tr>';
            }
            ?>
        </tbody>
    </table>
</section>

<script src="js/admin_script.js"></script>
</body>
</html>
