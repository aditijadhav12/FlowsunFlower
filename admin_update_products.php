<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['update_product'])){

   $update_p_id = $_POST['update_p_id'];
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $price = mysqli_real_escape_string($conn, $_POST['price']);
   $description = mysqli_real_escape_string($conn, $_POST['description']);  // Corrected line

   // Update the product's details in the database
   mysqli_query($conn, "UPDATE `products` SET name = '$name', description = '$description', price = '$price' WHERE id = '$update_p_id'") or die('query failed');

   // Process the image upload
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_images/'.$image;  // Correct the folder path here

   $old_image = $_POST['update_p_image'];

   if(!empty($image)){
      // Check for image size (max 2MB)
      if($image_size > 2000000){
         $message[] = 'Image file size is too large!';
      } else {
         // Generate a unique name for the image to avoid conflicts
         $image_ext = pathinfo($image, PATHINFO_EXTENSION);
         $image_name = time().rand(1000,9999).".".$image_ext; // Add timestamp and random number for uniqueness
         $image_folder = 'uploaded_images/'.$image_name; // Update the image folder path with the new name

         // Update the image in the database
         mysqli_query($conn, "UPDATE `products` SET image = '$image_name' WHERE id = '$update_p_id'") or die('query failed');

         // Move the uploaded file to the desired folder
         move_uploaded_file($image_tmp_name, $image_folder);

         // Delete the old image if it exists
         if(file_exists('uploaded_images/'.$old_image)){
            unlink('uploaded_images/'.$old_image);
         }

         $message[] = 'Image updated successfully!';
      }
   }

   $message[] = 'Product updated successfully!';

}

?>




<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update product</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<section class="update-product">

<?php

   $update_id = $_GET['update'];
   $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$update_id'") or die('query failed');
   if(mysqli_num_rows($select_products) > 0){
      while($fetch_products = mysqli_fetch_assoc($select_products)){
?>

<form action="" method="post" enctype="multipart/form-data">
   <img src="uploaded_images/<?php echo $fetch_products['image']; ?>" class="image"  alt="">
   <input type="hidden" value="<?php echo $fetch_products['id']; ?>" name="update_p_id">
   <input type="hidden" value="<?php echo $fetch_products['image']; ?>" name="update_p_image">
   <input type="text" class="box" value="<?php echo $fetch_products['name']; ?>" required placeholder="update product name" name="name">
   <input type="number" min="0" class="box" value="<?php echo $fetch_products['price']; ?>" required placeholder="update product price" name="price">
   <textarea name="description" class="box" required placeholder="update product details" cols="30" rows="10"><?php echo $fetch_products['description']; ?></textarea>
   <input type="file" accept="image/jpg, image/jpeg, image/png" class="box" name="image">
   <input type="submit" value="update product" name="update_product" class="btn" style="background-color:#74265f; width:100%;">
   <a href="admin_products.php" class="option-btn">go back</a>
</form>

<?php
      }
   }else{
      echo '<p class="empty">no update product select</p>';
   }
?>

</section>













<script src="js/admin_script.js"></script>

</body>
</html>