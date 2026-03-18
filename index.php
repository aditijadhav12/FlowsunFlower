<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link href="images/fevicon.jfif" rel="icon" type="image/x-icon" >
    <link rel="stylesheet" href="css/style.css"/>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
  </head>

  <body>
    <!-- navigation  bar -->
    <header class="header">
      <div class="flex">
        <a href="home.php" class="logo">Flowsun Flower</a>

        <nav class="navbar">
          <ul>
            <li><a href="#">home</a></li>
            <li><a href="#achiv" title="It will scroll you bottom of same page" >About Us</a></li>
            <li><a href="#con" title="it redirect in footer">Contact</a></li>
            <!-- <li><a href="shop.php">Shop</a></li> -->
            <!-- <li><a href="orders.php">Orders</a></li> -->
            <li>
              <a href="#">Login</a>
              <ul>
                <li><a href="user_login.php">User</a></li>
                <li><a href="admin_login.php">Admin</a></li>
              </ul>
            </li>
          </ul>
        </nav>

        <!-- <div class="icons">
          <div id="menu-btn" class="fas fa-bars"></div>
          <a href="search_page.php" class="fas fa-search"></a>
          <div id="user-btn" class="fas fa-user"></div>
        </div> -->
      </div>
    </header>

    <!-- home section -->

    <section class="home">
   


     <div class="both_col" id="column">
        <div class="column left" >
            <h3>new collections</h3>
            <p>
              Let your life be like a wildflower, growing freely in the beauty and
              joy of each day.
            </p>
            <a href="about.php" class="btn">Start Exploring</a>
        </div>
        <div class="column right" >
           <img src="images/flower2.avif" id="flower_image">
        </div>
     </div>
    </section>

    <!-- achivment section -->
    <section class="achivment" id="achiv">
        <div class="container_three_box">
            <div class="customer">
                <img src="images/audience_10051061.png" width="10%" >
                 <h2>400+</h2>
                <h4>happy customer</h4>
    
            </div>
            <div class="customer">
                 <img src="images/delivery-truck_11685482.png" width="10%" >
                <!-- <h2>400+</h2> -->
               <h4>free delivery</h4>
            </div>
            <div class="customer">
                <img src="images/file_9396894.png" width="10%" >
                <h2>500+</h2>
               <h4>orders completed</h4>
            </div>
        </div>
    </section>

    <!-- footer section -->
    <section class="footer" id="con">

        <div class="box-container">
    
            <div class="box">
              <div class="content">
                <h3>Flowsun Flower</h3>
               <p>Flowsun Flower is an online flower shop dedicated to providing fresh, handpicked flowers for all occasions. Whether you're celebrating a wedding, anniversary, or simply brightening someone's day, we offer a wide range of flower arrangements. We guarantee freshness, quality, and speedy delivery.</P>
               <div class="social_index">
               <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
</div>
             </div> 
            </div>
    
            <div class="box">
            <div class="content">
                <h3>special facilities</h3>
               <ul>
                <li>free home delivery</li>
                <li>24/7 support</li>
              </ul>
            </div>
</div>
    
            <div class="box">
            <div class="content">
                <h3>contact us</h3>
                <p> <i class="fas fa-map-marker-alt"></i> pune, india - 123-456 </p>
                <p> <i class="fas fa-phone"></i> +111-222-3333 </p>
                <p> <i class="fas fa-envelope"></i> FlowsunFlower@gmail.com </p>
            </div>
            </div>
    
            <!-- <div class="box">
                <h3>follow us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i>facebook</a>
                <a href="#"><i class="fab fa-twitter"></i>twitter</a>
                <a href="#"><i class="fab fa-instagram"></i>instagram</a>
                <a href="#"><i class="fab fa-linkedin"></i>linkedin</a>
            </div> -->
    
        </div>
    
        <!-- <div class="credit">&copy; copyright @ <?php echo date('Y'); ?> by <span>mr.xyz</span> </div> -->
    
    </section>
  </body>
</html>
