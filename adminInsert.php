<?php
@include 'config.php';

// Example admin data
$name = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT); // Hash the password

// Insert the admin record
$query = "INSERT INTO admin (name, password) VALUES ('$name', '$password')";
if (mysqli_query($conn, $query)) {
    echo "Admin record created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
