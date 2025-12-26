<?php
$sql=mysqli_connect("localhost","root","");
mysqli_select_db($sql,"flowers_shop");
session_start();
if(isset($_SESSION['total_price'])){
    $total=$_SESSION['total_price'];
}
else{
    echo "no total";
}

if (!isset($_SESSION['client_id'])) {
    echo "No client";
    exit();
} else {
    $client_id = $_SESSION['client_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="checkaccount.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Great+Vibes&family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>CHECKOUT</h1>
    </header>
    <div class="check">
    <table border="0">
        <tr>
            <th colspan="2">IN YOUR BAG</th>
        </tr>
        <tr>
            <td>Order Price</td><td name="total" id="total"><?php echo $total .'$'; ?></td>
        </tr>
            <td>Delivery</td><td name="delivery" id="delivery"><?php echo '3$';?></td>
        </tr>
        <tr>
            <td>TVA</td><td  name="tva" id="tva"><?php echo '2%';?></td>
        </tr>
        <tr>
            <td>Total</td><td name="total_price" id="total_price"><?php 
            $tot=($total + 3)*(1+(2/100)) ."$";
            echo $tot;
            ?></td>
        </tr>
        <tr>
        <td>
                    <form action="ordernow.php" method="post">
                        <button type="submit" name="order">Continue</button>
                    </form>
                </td>
                <td>
                    <a href="cart.php"><button type="submit" name="cancel">Go Back</button></a>
                    </form>
            </td>
        </tr>

    </table>
    </div>
</body>
</html>