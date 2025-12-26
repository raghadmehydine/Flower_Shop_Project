<?php
session_start();
$sql = mysqli_connect("localhost", "root", "");
mysqli_select_db($sql, "flowers_shop");
if(!isset($_SESSION['client_id']) && !isset($_SESSION['category'])){echo "error occurred";}
else{
$client_id=$_SESSION['client_id'];
$category = $_SESSION['category'];
}
?>
<html>
<head>
    <link rel="stylesheet" href="birthday.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .b1 {
            border: none;
            border-radius: 15px;
            background-color: rgb(214, 214, 244);
            padding: 5px;
            width: 150px;
            font-family: 'Cinzel Decorative', serif;
            font-weight: bold;
            font-size: 12px;
            cursor: pointer;
            color: rgb(114, 106, 106);
            transition: background-color 0.3s ease;
        }
        .b1:hover {
            background-color: rgb(178, 159, 206);
        }
        </style>
</head>
<body>
    <div class="div1">
        <h3><a href="orders.php" class="a2">Customize</a></h3>
        <fieldset style="border-radius:20px;">
            <legend><h3 style="color:rgb(109, 109, 109);  font-family: 'Cinzel Decorative', serif;"> OCCASIONS: </h3></legend> 
            <a href="birthday.php" class="a1"> Birthday  </a><br>
            <a href="Valentine.php" class="a1"> Valentine</a><br>
            <a href="Graduation.php" class="a1"> Graduation  </a><br>
            <a href="Apology.php" class="a1"> Apology </a><br>
        </fieldset>
        <h3><a href="Grap&go.php" class="a2">Grab & Go </a></h3>
        <?php
         if($category=='admin'){
            echo "<h3><a href='openadmin.php' class='a2'>Admin Page</a></h3>";
         }
        ?>
        <h4><a href="cancel.php" class="a2">Cancel order</a></h4>
        <h4><a href="flowersdes.php" class="a2">Home Page</a></h4>
    </div>

    <section class="products">
        <h1 class="heading">Send a bloom, share a smile</h1>
        <a href="cart.php">
        <button class="cart"><img src="cart.jpg" class="cart1"></button></a>
        <div class="scroll-container">
        <div class="box-container">
        <?php
            $q1 = "SELECT image, description,price,bouquet_name,bouquet_id,discount ,new_price FROM bouquet WHERE event_name='Graduation'";
            $result1 = mysqli_query($sql, $q1);
            if ($result1) {
                while ($row1 = mysqli_fetch_array($result1)) {
            ?>
           <form action="" method="POST">
           <input type="hidden" name="bouquet_id" value="<?php echo $row1["bouquet_id"]; ?>">
           <input type="hidden" name="image" value="<?php echo $row1["image"]; ?>">
           <input type="hidden" name="product_name" value="<?php echo $row1['bouquet_name']; ?>">
           <input type="hidden" name="price" value="<?php echo $row1['new_price']; ?>">
  <div class="box">
    <div class="box-left">
      <img src="<?php echo $row1["image"]; ?>" alt="Flower image" />
    </div>
    <div class="box-right">
      <div class="description design"><?php echo $row1["description"];?></div>

      <?php
if($row1["discount"]==1){
    echo '
    <div class="price" style="text-decoration: line-through; color:red;" name="price">';
        $s=$row1["price"];
        echo $s."$";
        echo '</div>
      <div class="price" style="color:green; margin:0;" name="price">';
      $p1= $row1["new_price"];
      echo $p1."$";echo' </div>';
      
 }else{
   echo ' <div class="price" name="price">';
        $s=$row1["price"];
        echo $s."$"; echo '</div>';
    
 } ?>
      <div class="add">
      <input type="submit" value="Add to cart" name="add_to_cart" class="b1">
      </div>
    </div>
  </div>
</form>

            <?php
                }
            } else {
                echo "Error: Could not fetch images.";
            }
            ?>
              <?php
      if (isset($_POST['add_to_cart'])) {
        $image = $_POST['image'];
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        $q2 = "INSERT INTO cart (client_id, image, product_name, price, quantity, action) 
               VALUES ($client_id, '$image', '$product_name', $price, 1, 'added')";
        $result2 = mysqli_query($sql, $q2);
        if (!$result2) {
            echo "<script type='text/javascript'>alert('Error adding to cart: " . mysqli_error($sql) . "');</script>";
        }
    }
    ?>
        </div>
    </section>
</body>
</html>