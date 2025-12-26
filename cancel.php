<?php
// Database connection
$sql = mysqli_connect("localhost", "root", "");
mysqli_select_db($sql, "flowers_shop");
session_start();

if (isset($_SESSION['client_id'])) {
    $client = $_SESSION['client_id'];
} else {
    echo "Client not found";
    exit();
}
// Fetching client name
$query = "SELECT full_name FROM client WHERE client_id='$client'";
$result = mysqli_query($sql, $query);
if ($result) {
    $row = mysqli_fetch_array($result);
    $client_name = $row["full_name"];
} else {
    die("Query failed: " . mysqli_error($sql));
}

// Fetching product and stock information
$q1 = "SELECT havecolor.color_id, havecolor.flower_id, havecolor.stock_quantity, color.color_name, flower.name 
       FROM havecolor 
       JOIN color ON color.color_id = havecolor.color_id 
       JOIN flower ON flower.flower_id = havecolor.flower_id";
$res = mysqli_query($sql, $q1);

$stock = [];
while ($data = mysqli_fetch_array($res)) {
    $nom = $data['color_name'] . " " . $data['name'];
    $stock[] = [
        'prod' => $nom, 
        'color_id' => $data['color_id'], 
        'flower_id' => $data['flower_id'], 
        'quantity' => $data['stock_quantity']
    ];
}

?>

<html>
<head>
    <link rel="stylesheet" href="cancel.css">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Great+Vibes&family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
</head>    
<body style="background-image:url('log.jpg'); background-position: center; background-size: cover; height: 100vh;">
    <form action="" method="POST">
        <div>
            <button type="submit" value="Cancel your order?" name="cancel" class="cancel" style="color:white;">Cancel your order?</button><br>
            <a href="ordernow.php" style="position:absolute;top:60%;left:50%;transform: translate(-60%, -50%);">Go Back</a>
        </div>
        <div id="can" class="red"></div>
    </form>

    <?php
    if (isset($_POST["cancel"])) {
        $cancel_time = date("Y-m-d H:i:s");
        $order = "SELECT order_id, order_date, cart_id, status, product_name, quantity FROM orders WHERE client_id='$client' AND status != 'cancelled'";
        $ord = mysqli_query($sql, $order);

        if ($ord) {
            while ($row = mysqli_fetch_array($ord)) {
                $name = $row["product_name"];
                $quantity = $row["quantity"];
                $order_id = $row["order_id"];
                $otime = $row["order_date"];
                $orderTimestamp = strtotime($otime);
                $cancelTimestamp = strtotime($cancel_time);
                $timeDifference = $cancelTimestamp - $orderTimestamp;

                if ($timeDifference <= 3600) {
                    $update = "UPDATE orders SET status='cancelled' WHERE cart_id='" . $row["cart_id"] . "'";
                    $res = mysqli_query($sql, $update);

                    if ($res) {
                        echo "<script type='text/javascript'>
                              document.getElementById('can').innerHTML='Your Order Is Cancelled';</script>";
                    } else {
                        echo "<script type='text/javascript'>
                              document.getElementById('can').innerHTML='Your order can't be cancelled due to deadline';</script>";
                        echo "Error: " . mysqli_error($sql); // Debugging the error
                    }
                    // If product matches, update stock
                    // Change the comparison logic based on actual product name or ID
                    $prod_match = false;
                    foreach ($stock as $product) {
                        if ($name == $product['prod']) {  // Match by product name
                            $prod_match = true;
                            $color = $product['color_id'];
                            $flow = $product['flower_id'];
                            break;
                        }
                    }

                    if ($prod_match) {
                        $q2 = "UPDATE havecolor SET stock_quantity = stock_quantity + $quantity 
                               WHERE color_id = '$color' AND flower_id = '$flow'";
                        $update_stock = mysqli_query($sql, $q2);

                        if ($update_stock) {
                            echo "<script type='text/javascript'>alert('Stock updated successfully');</script>";
                        } else {
                            echo "<script type='text/javascript'>alert('Failed to update stock');</script>";
                            echo "Error: " . mysqli_error($sql); // Debugging the error
                        }
                    }
                } else {
                    echo "<script type='text/javascript'>alert('Order cannot be cancelled after 1 hour');</script>";
                }
            }
        } else {
            echo "<script type='text/javascript'>
                  alert('Failed to fetch order details: " . mysqli_error($sql) . "');</script>";
        }
    }
    ?>

</body>
</html>
