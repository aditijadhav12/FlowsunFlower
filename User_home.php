<?php
@ include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <style>
      .upcoming-sales {
    background-color: #f8f9fa; /* Light background color for better readability */
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-top: 150px;
    font-family: Arial, sans-serif;
}

.upcoming-sales h2 {
    font-size: 24px;
    font-weight: bold;
    color: #a832aa;
    margin-bottom: 15px;
    text-align: center;
}

.upcoming-sales ul {
    list-style-type: none;
    padding: 0;
}

.upcoming-sales ul li {
    background-color: #ffffff; /* White background for each event */
    border: 1px solid #ddd; /* Light border */
    border-radius: 5px;
    margin-bottom: 10px;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.upcoming-sales ul li:hover {
    background-color: #e9ecef; /* Light gray hover effect */
    transform: scale(1.02); /* Slight zoom effect on hover */
}

.upcoming-sales ul li strong {
    color:#a832aa; /* Blue color for event title */
    font-size: 2.5rem;
}

.upcoming-sales ul li p {
    font-size: 2rem;
    color: #555;
    margin-top: 5px;
}

.upcoming-sales ul li .date-range {
    font-size: 2rem;
    color: #888;
    font-style: italic;
}

      </style>
</head>
<body>
    <!-- <header class="header">
        <div class="flex">
          <a href="home.php" class="logo">Flowsun Flower.</a>
  
          <nav class="navbar">
            <ul>
              <li><a href="home.php">home</a></li>
              <li><a href="about.php">About Us</a></li>
              <li><a href="contact.php">Contact</a></li>
              <li><a href="shop.php">Shop</a></li>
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
  
           
       
      </header>-->
      <?php 
      @include 'user_header.php';
      ?>


      <section class="user_dashboard">

        <div class="user_content">
           <h3>Blossom with beauty</h3>
           <p>Blossoming into a new day, one petal at a time</p>
           <div class="user_btn">
           <a href="about.php"class="btn2" >Shop the Beauty</a>
        </div>
        </div>
     
     </section>
     <section class="upcoming-sales">
    <h2>Upcoming Sales and Events</h2>
    <ul>
        <li style="font-size:2rem;"><strong>Winter's Flower Sale:</strong> Get 20% off on all flowers from January 15th to March 20th!</li>
         <li style="font-size:2rem;"><strong>Republic Day Special:</strong> Exclusive flower bouquets and discounts available from January 1st to January 26th.</li>
        <li style="font-size:2rem;"><strong>Valentine's Day Special:</strong>Get 50% Exclusive flower bouquets and discounts available from January 30th to Feburary 15th.</li>
        <li style="font-size:2rem;"><strong>Rose Day Special:</strong> Exclusive flower rose and discounts available from January 30th to Feburary 15th.</li>
    </ul>
</section>






   
     <?php @include 'footer.php'; ?>
</body>
</html>




