<?php
@include 'config.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    // Handle image upload
    $image = $_FILES['image']['name'];
    $image_temp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_images/' . $image;

    if (move_uploaded_file($image_temp_name, $image_folder)) {
        $query = "INSERT INTO products (name, description, price, image) 
                  VALUES ('$name', '$description', '$price', '$image')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Product added successfully!');</script>";
        } else {
            echo "<script>alert('Error adding product: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Failed to upload image.');</script>";
    }
}



if (isset($_GET['delete'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete']);

    // Fetch the product image path for deletion
    $query = "SELECT image FROM products WHERE id = '$delete_id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $image_path = 'uploaded_images/' . $row['image'];

        // Delete the product from the database
        $delete_query = "DELETE FROM products WHERE id = '$delete_id'";
        if (mysqli_query($conn, $delete_query)) {
            // Remove the image file from the server
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            echo "<script>alert('Product deleted successfully!');</script>";
        } else {
            echo "<script>alert('Failed to delete product: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Product not found!');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
<?php
   @ include 'admin_header.php';
   ?>
    <section class="add-products">
        <form action="" method="post" enctype="multipart/form-data">
            <h3>Add Product</h3>
            <input type="text" name="name" class="box" placeholder="Enter product name" required>
            <textarea name="description" class="box" placeholder="Enter product description" required></textarea>
            <input type="number" name="price" class="box" placeholder="Enter product price" required>
            <input type="file" name="image" class="box" accept="image/*" required>
            <input type="submit" class="btn" name="submit" value="Add Product"  style="background-color:#74265f;"/>
        </form>
    </section>

    <section class="show-products">

   <div class="box-container">

      <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <div class="box">
         <div class="price" style="background-color:#74265f;">Rs<?php echo $fetch_products['price']; ?>/-</div>
         <img class="image" src="uploaded_images/<?php echo $fetch_products['image']; ?>" alt=""  style="height: 30rem;
   margin-bottom: .5rem;
   width: 100%;" >
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <div class="description" style="font-size:2rem;"><?php echo $fetch_products['description']; ?></div>
         <a  style="background-color:#74265f;" href="admin_update_products.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">update</a>
         <a href="admin_products.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>
   </div>
   

</section>


</body>
</html>