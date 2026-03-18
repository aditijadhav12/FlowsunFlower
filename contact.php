<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id']; // Ensure this is set when the user logs in

if (!isset($user_id)) {
    header('location:user_login.php');
    exit(); // Prevent further script execution
}

if (isset($_POST['send'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    // Check if the same message already exists for the user
    $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE user_id = '$user_id' AND name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('Query failed');

    if (mysqli_num_rows($select_message) > 0) {
        $message[] = 'Message already sent!';
    } else {
        // Insert the new message
        $insert_message = mysqli_query($conn, "INSERT INTO `message` (user_id, name, email, number, message) VALUES ('$user_id', '$name', '$email', '$number', '$msg')") or die('Query failed');

        if ($insert_message) {
            $message[] = 'Message sent successfully!';
        } else {
            $message[] = 'Failed to send the message.';
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>contact</title>
   <!-- <link href="css/style.css" rel="stylesheet"> -->
    <style>
        .contactForm{
            margin-top:100px;
        }
.contactForm form{
   max-width: 50rem;
   background-color: var(--white);
   /* border-radius: .5rem; */
   box-shadow: var(--box-shadow);
   border:var(--border);
   text-align: center;
   padding:2rem;
   margin-top:200px;
   margin:0 auto;
}

.contactForm form h3{
   font-size: 2.5rem;
   margin-top: 2rem;
   color:var(--black);
   text-transform: uppercase;
}

.contactForm form .box{
   width: 100%;
   /* border-radius: .5rem; */
   border:var(--border);
   margin:1rem 0;
   padding:1.2rem 1.4rem;
   font-size: 1.8rem;
   color:var(--black);
   background-color: var(--light-bg);
}

.contactForm form textarea{
   height: 15rem;
   resize: none;
}

        </style>
  

</head>
<body>
   
<?php @include 'user_header.php'; ?>



<section class="contactForm">
<h3 style="text-align:center; font-size:3rem; margin-bottom:50px; color:#a832aa;">We value your feedback – tell us what you think!</h3>
    <form action="" method="POST">
        <h3>Share Your Feedback</h3>
        
        <input type="text" name="name" placeholder="enter your name" class="box" required> 
        <input type="email" name="email" placeholder="enter your email" class="box" required>
        <input type="number" name="number" placeholder="enter your number" class="box" required>
        <textarea name="message" class="box" placeholder="enter your feedback" required cols="30" rows="10"></textarea>
        <input type="submit" value="Share Now" name="send" class="btn" style=" width: 100%;
   background-color: #a832aa;padding:10px; border:2px solid white;border-radius:10px;text-transform:capitalize;font-size:2rem;color:white;">
    </form>

</section>






<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>