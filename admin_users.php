<?php
@include 'config.php';

session_start();

// Ensure admin is logged in
$admin_id = $_SESSION['admin_id'];
if (!isset($admin_id)) {
    die("Admin not logged in. Redirecting...");
    header('location:admin_login.php');
    exit();
}

// Query to fetch user details
$query = "SELECT id, email FROM users ORDER BY id";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn)); // Debugging query issues
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Users</title>
    <link rel="stylesheet" href="css/admin_style.css">
    <style>
        /* table,th,tr,td{
           border:2px solid white;
           background-color:#74265f;
           color:white;
        }
        .table-container {
    display: flex;
    justify-content: center; Centers horizontally
    align-items: center; Centers vertically
    height: 100vh; Makes container full height of viewport
} */

       
        </style>
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="responsive-table">
    <h1 style="text-align:center;font-size:2rem">User Details</h1>
    <div class="table-container">
    <table class="user-table">
        <thead>
            <tr>
                <th >User ID</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['email']) . "</td>
                            <td>
                                <a href='admin_users.php?delete=" . $row['id'] . "' class='delete-btn' onclick='return confirm(\"Delete this user?\");'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo '<tr><td colspan="3">No users found</td></tr>';
            }
            ?>
        </tbody>
    </table>
    </div>
</section>

<script src="js/admin_script.js"></script>
</body>
</html>

<?php
// Handle user deletion if requested
if (isset($_GET['delete'])) {
    $user_id_to_delete = mysqli_real_escape_string($conn, $_GET['delete']);

    // Delete the user from the database
    $delete_query = "DELETE FROM users WHERE id = '$user_id_to_delete'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        echo "<script>alert('User deleted successfully.');</script>";
        echo "<script>window.location.href = 'admin_users.php';</script>";
    } else {
        echo "<script>alert('Failed to delete user.');</script>";
    }
}
?>
