<?php
$sql=mysqli_connect("localhost","root","");
mysqli_select_db($sql,"flowers_shop");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Great+Vibes&family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="adminorders.css">
    <title>Document</title>
</head>
<body>
    <div class="cancel">
    <p>Cancelled Orders</p>
    <?php
    $r=1;
    $cancel = "SELECT full_name, GROUP_CONCAT(product_name SEPARATOR ', ') AS products FROM orders WHERE Status='cancelled' GROUP BY full_name,order_date";
    $result=mysqli_query($sql,$cancel);
    if($result){
        while($row=mysqli_fetch_array($result)){
            $cancelled_product=$row["products"];
            $name_cancelled=$row["full_name"];
            echo $r.".".$name_cancelled .": ".$cancelled_product."<br>";
            $r++;
        }
    }
    ?>
    </div>
    <div class="deliver">
        <p>Our Orders</p>
        <?php
        $money=0;
        $c=1;
             $delivered = "SELECT total_price,product_name,full_name, GROUP_CONCAT(product_name SEPARATOR ', ') AS products, SUM(total_price) AS total_price FROM orders WHERE Status='delivered' GROUP BY full_name,order_date";
        $response=mysqli_query($sql,$delivered);
        if($response){
            while($data=mysqli_fetch_array($response)){
                $delivered_product=$data["products"];
                $name_delivered=$data["full_name"];
                $delivered_price=$data["total_price"];
                $delivered_price+=3 * (1 + (2 / 100)); 
                $money+=$delivered_price;
                echo $c.".". $name_delivered .": ".$delivered_product." / Total: ". $delivered_price ."<br>";
                $c++;
            }
            echo "<div class='total'>Total Profit: ". $money."$ </div>";
        }
        ?>
    </div>
</body>
</html>