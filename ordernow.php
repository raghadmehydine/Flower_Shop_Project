<?php
$sql = mysqli_connect("localhost", "root", "");
mysqli_select_db($sql, "flowers_shop");
session_start();

if (isset($_SESSION['client_id'])) {
    $client = $_SESSION['client_id'];
} else {
    echo "client not found";
    exit();
}
$query = "SELECT full_name FROM client WHERE client_id='$client'";
$result = mysqli_query($sql, $query);
if ($result) {
    $row = mysqli_fetch_array($result);
    $name = $row["full_name"];
} else {
    die("Query failed: " . mysqli_error($sql));
}
?>
<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Great+Vibes&family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <title>Order Now</title>
    <style>
    body {
    display: flex;
    justify-content:flex-start;
    align-items: center;
    height: 100vh; /* Full viewport height */
    margin-left:10px; /* Remove default margin */
    overflow: hidden;

}

.center {
    display: flex;
    flex-direction: column; /* Stack items vertically */
    justify-content: center;
    align-items: center;
    width:45%;
}

.parag {
    font-size: 20px;
    font-weight: bold;
    color: rgb(117, 80, 168);
    font-family: 'Cinzel Decorative', serif;
}

.star {
    font-size: 30px;
    cursor: pointer;
}

.star.gold {
    color: gold;
}
textarea{
    width:500px;
    height:40px;
    padding:5px;
    padding-left: 10px;
    border: none;
}
input[type='text']{
    height:30px;
    width:400px;
    border-radius:50px;
    padding:5px;
    padding-left: 10px;
    border: none;
}
.address{
    font-size:20px;
    font-weight: bold;
    color: rgb(117, 80, 168);
    font-family: 'Cinzel Decorative', serif;
}
.done{
    margin-top:20px;
    font-size:20px;
    font-family:'Cinzel Decorative', serif;
    font-weight:bold;
    background-color:rgb(117, 80, 168);
   width:180px;
   height:40px;
   border:none;
   border-radius: 30px;
   color:white;
}

.cancel{
    margin-top: 20px;
    font-size: 20px;
    font-weight: bold;
    color: rgb(117, 80, 168);
    font-family: 'Cinzel Decorative', serif;
}

.cancel_par{
    font-size: 20px;
    font-weight: bold; 
}
</style>
</head>
<body style=" background-image:url('bye.jpg');  background-position: center; background-size: cover; height: 100vh;">
    <form action="" method="POST" class="center">
        <label for="address" class="address">Please enter your Address</label>
        <input type="text" name="address" placeholder="Lebanon/District" required><br>
        <p style="  font-size:16px; margin-bottom:30px;">Thank you <?php echo $name; ?> for choosing Anthophilia! We hope our blooms brighten your day.</p>
        <p class="parag"> Please leave a comment and rate our shop!</p>
        <textarea placeholder="We'd love to hear your thoughts!" name="feedback"></textarea>
        <label for="rating"></label>
        <div class="rating">
            <span class="star" value="1">☆</span>
            <span class="star" value="2">☆</span>
            <span class="star" value="3">☆</span>
            <span class="star" value="4">☆</span>
            <span class="star" value="5">☆</span>
        </div>
        <button type="submit" value="Done" class="done" name="done">Order Now</button>
        <div style="margin-top:20px;">Please be advised that you have one hour to cancel your order. After this period, the order will be processed and cannot be canceled. Thank you for your understanding."
            <a href="cancel.php">Cancel Your order </a><br><br>
            <a href="checkaccount.php">Go Back</a>
        </div>
    </form>
    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.star');
        let ratingInput = document.createElement('input');
        ratingInput.type = 'hidden';
        ratingInput.name = 'rating';
        document.querySelector('form').appendChild(ratingInput);

        stars.forEach((star, index) => {
            star.addEventListener('click', function() {
                ratingInput.value = star.getAttribute('value');
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.classList.add('gold');
                    } else {
                        s.classList.remove('gold');
                    }
                });
            });
        });
    });
    </script>
    <?php
    if (isset($_POST["done"])) {
        if(isset($_POST["address"])){
            $add=$_POST["address"];
            $address="UPDATE client SET address='$add' WHERE client_id='$client'";
            mysqli_query($sql,$address);
        }
        $sel = "SELECT cart.cart_id, cart.product_name, cart.price,cart.quantity,client.full_name 
                FROM cart
                JOIN client ON client.client_id = cart.client_id 
                WHERE cart.client_id = '$client'";
        $res = mysqli_query($sql, $sel);
        if ($res) {
            while ($row = mysqli_fetch_array($res)) {
                $quantity=$row['quantity'];
                $cart = $row["cart_id"];
                $name = $row["full_name"];
                $product_name = $row["product_name"];
                $price = $row["price"]*$row["quantity"];
                $current = date("Y-m-d H:i:s");
                $ins = "INSERT INTO orders(cart_id,client_id,full_name, product_name,quantity,total_price, order_date, status) 
                        VALUES($cart,$client,'$name', '$product_name',$quantity,$price, '$current', 'delivered')";
                $result = mysqli_query($sql, $ins);
                if (!$result) {
                    echo "<script type='text/javascript'>
                          alert('Insert failed');</script>"; 
                }
            }
        } else {
            echo "Error in selection query";
        }

        $flower = "SELECT stock_quantity,havecolor.color_id,havecolor.flower_id,color.color_name,flower.name
                   FROM havecolor 
                   JOIN flower ON havecolor.flower_id = flower.flower_id
                   JOIN color ON havecolor.color_id = color.color_id";
        $flowername = mysqli_query($sql, $flower);
        if ($flowername) {
            while ($row = mysqli_fetch_array($flowername)) {
                $color = $row["color_id"];
                $flwr = $row["flower_id"];
                $flower_name = $row["color_name"] . " " . $row["name"];
                $number = $row["stock_quantity"];
                $stock = "SELECT product_name, quantity FROM cart WHERE product_name = '$flower_name'";
                $stock_quan = mysqli_query($sql, $stock);
                if ($stock_quan) {
                    while ($row2 = mysqli_fetch_array($stock_quan)) {
                        $cart_quantity = $row2["quantity"];
                        $new_stock = $number - $cart_quantity;
                        $_SESSION["new_stock"]= $new_stock;
                        $update = "UPDATE havecolor SET stock_quantity = '$new_stock' 
                                   WHERE color_id = '$color' AND flower_id = '$flwr'";
                        $response = mysqli_query($sql, $update);
                        if ($response) {
                            echo "<script type='text/javascript'>
                                  alert('Stock updated');</script>"; 
                        } else {
                            die("Update failed: " . mysqli_error($sql));
                        }
                    }
                } else {
                    echo "<script type='text/javascript'>alert('No matching product names found in the cart');</script>";
                }
            }
        } else {
            echo "Error in flower query: " . mysqli_error($sql);
        }
        if(isset($_POST["feedback"]) && isset($_POST["rating"])){
            $comment=$_POST["feedback"];
            $rate=$_POST['rating'];
            $rating="INSERT INTO review(client_id,comment,rating) VALUES($client,'$comment',$rate)";
            $rat=mysqli_query($sql,$rating);
        }
       // Clear the cart after order is placed
        $delete="DELETE FROM cart WHERE client_id='$client'";
        $resu=mysqli_query($sql,$delete);
        if(!$resu){
            echo "<script type='text/javascript'>
            alert('Cart clear failed');</script>"; 
        }
    }
    ?>
</body>
</html>
