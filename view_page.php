<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['add_to_wishlist'])){

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    
    $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_wishlist_numbers) > 0){
        $message[] = 'already added to wishlist';
    }elseif(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    }else{
        mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
        $message[] = 'product added to wishlist';
    }

}

if(isset($_POST['add_to_cart'])){

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    }else{

        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

        if(mysqli_num_rows($check_wishlist_numbers) > 0){
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }

        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
        $message[] = 'product added to cart';
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>quick view</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <style>
    .quick-view form{
   max-width: 60rem;
   padding:2rem;
   text-align: center;
   border:var(--border);
   box-shadow: var(--border);
   /* border-radius: .5rem; */
   background-color: var(--white);
   margin:0 auto;
}

.quick-view form .image{
   height: 33rem;
   border:var(--border);
   /* border-radius: .5rem; */
}

.quick-view form .name{
   margin:1rem 0;
   font-size: 2rem;
   color:var(--black);
}

.quick-view form .price{
   color:var(--red);
   font-size: 2.5rem;
   padding:.5rem 0;
}

.quick-view form .details{
   padding:1rem 0;
   font-size: 1.5rem;
   color:var(--light-color);
   line-height: 2;
}

.quick-view form .qty{
   width: 100%;
   padding:1.2rem 1.4rem;
   font-size: 1.8rem;
   color:var(--black);
   /* border-radius: .5rem; */
   border:var(--border);
   margin:.5rem 0;
}
    </style>

</head>
<body>
      <?php 
      @include 'user_header.php';
      ?>



<section class="quick-view">

    <h1 class="title" style="font-size:3rem;text-transform:capitalize;margin-top:50px; text-align:center;">product details</h1>

    <?php  
        if(isset($_GET['pid'])){
            $pid = $_GET['pid'];
            $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$pid'") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
    ?>
    <form action="" method="POST" class="box">
         <img src="uploaded_images/<?php echo $fetch_products['image']; ?>" alt="" class="image">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <div class="total-price" style="font-size:3rem;">
      Total: $<span class="total-price-span"><?php echo $fetch_products['price']; ?></span> /-
   </div>
         <div style="font-size:2rem;" class="description"><?php echo $fetch_products['description']; ?></div>
         <!-- <input type="number" name="product_quantity" value="1" min="0" class="qty"> -->
         <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
         <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
         <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
         <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
         <input type="submit" value="add to wishlist" name="add_to_wishlist" class="option-btn" style=" width: 100%;
   background-color: #a832aa;padding:10px; border-radius:10px;text-transform:capitalize;font-size:2rem;color:white;margin-bottom:5px;">
         <input type="submit" value="add to cart" name="add_to_cart" class="btn" style=" width: 100%;
   background-color: #a832aa;padding:10px;border-radius:10px;text-transform:capitalize;font-size:2rem;color:white;">
      </form>
    <?php
            }
        }else{
        echo '<p class="empty">no products details available!</p>';
        }
    }
    ?>

    <!-- <div class="more-btn">
        <a href="home.php" class="option-btn" style=" width: 100%;
   background-color: #74265f;padding:10px; border:2px solid black;border-radius:10px;text-transform:capitalize;font-size:2rem;color:white;">go to home page</a>
    </div> -->

</section>






<?php @include 'footer.php'; ?>

<!-- <script src="js/script.js"></script> -->

<script>
   function updatePrice(input) {
      // Get the price from the hidden input field (product_price)
      var price = parseFloat(input.closest('.box').querySelector('input[name="product_price"]').value);
      
      // Get the quantity value entered by the user
      var quantity = parseInt(input.value);

      // Ensure the quantity is a valid number and greater than 0
      if (isNaN(quantity) || quantity <= 0) {
         quantity = 1;  // Default quantity is 1 if invalid
      }

      // Calculate the new total price
      var totalPrice = price * quantity;

      // Update the displayed total price for the specific product
      var totalPriceSpan = input.closest('.box').querySelector('.total-price-span');
      totalPriceSpan.innerText = totalPrice.toFixed(2); // Display the total price with 2 decimals
   }
</script>

</body>
</html>