<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="css/admin_style.css"> -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
        }
        .admin_dashboard{
   /* margin-top: 20px; */
   min-height: 100vh;
   background:url(../images/pexels-pixabay-36753.jpg) no-repeat;
   background-size: cover;
   background-position: center;
   display: flex;
   align-items: center;
   justify-content: center;
 }

        .dashboard {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            color: #5a5a5a;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h2 {
            color:#74265f;
            margin-bottom: 15px;
        }

        .card {
            background-color: #f3f8f3;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .card p {
            margin: 0;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background-color:#74265f;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        .button:hover {
            background-color:#74265f;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
 

    </style>
    
</head>
<body>
  
<?php 
@include 'admin_header.php';
?>

      <section class="admin_dashboard">
     

<div class="dashboard">
    <div class="header">
        <h1>Welcome Back, Admin!</h1>
        <p>Your floral world awaits!</p>
    </div>

    <!-- User Profile Section -->
    <div class="section">
        <h2>Profile</h2>
        <div class="card">
            <p><strong>Name:</strong> admin</p>
            <p><strong>Email:</strong> admin@gmail.com</p>
            <!-- <p><a href="#" class="button">Edit Profile</a></p> -->
        </div>
    </div>

    <!-- Current Orders Section -->
    <div class="section">
        <h2>Current Orders</h2>
        <div class="card">
            <p><strong>Order #12345:</strong> In Transit</p>
            <p>Expected Delivery: January 20, 2025</p>
            <p><a href="admin_order.php" class="button">Track Order</a></p>
        </div>
    </div>


   
   
    <!-- Gardening Tips Section -->
    <div class="section">
        <h2>Gardening Tips</h2>
        <div class="card">
            <p><strong>How to Keep Your Flowers Fresh:</strong></p>
            <p>Trim stems at a 45° angle and change water daily.</p>
        </div>
    </div>

    

    <!-- Support Section -->
    <div class="section">
        <h2>Need Help?</h2>
        <div class="card">
            <p>Visit our <a href="#">Help Center</a> or <a href="#">Contact Us</a>.</p>
        </div>
    </div>
</div>


       
     </section>
    
</body>
</html>