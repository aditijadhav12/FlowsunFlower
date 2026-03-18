<?php
@include 'config.php';

session_start();

// Ensure the admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('location:admin_login.php');
    exit();
}

// Handle delete functionality
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete']; // Sanitize the delete ID
    if ($delete_id > 0) {
        $delete_query = "DELETE FROM `message` WHERE id = $delete_id";
        $delete_result = mysqli_query($conn, $delete_query);

        if ($delete_result) {
            // Show success message or redirect
            echo 'Message deleted successfully!';
            header('location:admin_contact.php'); // Redirect after successful deletion
            exit();
        } else {
            echo 'Error: Could not delete the message. ' . mysqli_error($conn);
        }
    } else {
        echo 'Invalid message ID.';
    }
}

// Fetch messages from the database
$select_message = mysqli_query($conn, "SELECT * FROM `message`");

if (!$select_message) {
    die('Query Error: ' . mysqli_error($conn)); // Debugging query errors
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Messages</title>

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom admin CSS -->
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="messages">
    <h1 class="title">Feedback</h1>

    <div class="box-container">
        <?php
        if (mysqli_num_rows($select_message) > 0) {
            while ($fetch_message = mysqli_fetch_assoc($select_message)) {
                ?>
                <div class="box">
                    <p>User ID: <span><?php echo htmlspecialchars($fetch_message['user_id']); ?></span></p>
                    <p>Name: <span><?php echo htmlspecialchars($fetch_message['name']); ?></span></p>
                    <p>Number: <span><?php echo htmlspecialchars($fetch_message['number']); ?></span></p>
                    <p>Email: <span><?php echo htmlspecialchars($fetch_message['email']); ?></span></p>
                    <p>Message: <span><?php echo htmlspecialchars($fetch_message['message']); ?></span></p>
                    <a href="admin_contact.php?delete=<?php echo $fetch_message['id']; ?>" 
                       onclick="return confirm('Delete this message?');" 
                       class="delete-btn">Delete</a>
                </div>
                <?php
            }
        } else {
            echo '<p class="empty">You have no messages!</p>';
        }
        ?>
    </div>
</section>

</body>
</html>
