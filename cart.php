<?php
session_start();
$sql = mysqli_connect("localhost", "root", "");
if (!$sql) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_select_db($sql, "flowers_shop");

if (!isset($_SESSION['client_id'])) {
    echo "No client";
    exit();
} else {
    $client_id = $_SESSION['client_id'];
}

if (isset($_POST['add'])) {
    $update_value = $_POST['number'];
    $update_id = $_POST['cart_id'];
    $query1 = "UPDATE cart SET quantity = '$update_value' WHERE cart_id = '$update_id'";
    $updateQuery = mysqli_query($sql, $query1);
    if ($updateQuery) {
        header('location:cart.php');
        exit();
    } else {
        echo "Error updating cart: " . mysqli_error($sql);
    }
}

if (isset($_POST['remove'])) {
    $remove_id = $_POST['cart_id'];
    $query2 = "DELETE FROM cart WHERE cart_id = '$remove_id'";
    $removeQuery = mysqli_query($sql, $query2);
    if ($removeQuery) {
        header('location:cart.php');
        exit();
    } else {
        echo "Error removing from cart: " . mysqli_error($sql);
    }
}

$query = "SELECT * FROM cart WHERE client_id='$client_id' AND action='added'";
$result = mysqli_query($sql, $query);
$isEmpty = mysqli_num_rows($result) == 0;
$total_price = 0;
// if (isset($_POST['order'])) {
//     $q4 = "SELECT price, quantity FROM cart WHERE client_id='$client_id'";
//     $total_price_result = mysqli_query($sql, $q4);
//     if ($total_price_result) {
//     //     while ($row = mysqli_fetch_array($total_price_result)) {
//     //         $tp+= $row["price"] * $row["quantity"];
//     //     }
//     //     // $q4 = "SELECT * FROM cart WHERE cart.client_id='$client_id'";
//     //     // $up = mysqli_query($sql, $q4);
//     // } else {
//     //     echo "Error calculating total price: " . mysqli_error($sql);
//     // }
// }}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cart.css">
    <style type="text/css">
        .order-now {
            width: 200px;
            height: 50px;
            font-size: 18px;
            background-color: rgb(150, 150, 194);
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            border: none;
            cursor: pointer;
            color: white;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
    <title>Shopping Cart</title>
</head>
<body>
    <header>
        <section class="shopping-cart"><h1>Shopping Cart</h1></section>
    </header>
    <div class="container">
        <table>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Action</th>
            </tr>
            <?php
            if (!$isEmpty) {
                while ($row = mysqli_fetch_array($result)) {
                    $total = $row["quantity"] * $row["price"];
                    $total_price += $total; 
                    $id = $row["cart_id"];
                    echo "
                        <tr>
                            <td><img src='" . $row["image"] . "'></td>
                            <td>" . $row["product_name"] . "</td>
                            <td>" . $row["price"] . "</td>
                            <input type='hidden' name='cart_id' value='" . $id . "' />
                            <td>
                                <form method='POST' action='cart.php'>
                                    <input type='number' value='" . $row["quantity"] . "' id='number' name='number'>
                                    <input type='hidden' name='cart_id' value='" . $id . "' />
                                    <input type='submit' value='Add' class='add' name='add'>
                                </form>
                            </td>
                            <td>" . $total . "$</td>
                            <td>
                                <form method='POST' action='cart.php'>
                                    <input type='hidden' name='cart_id' value='" . $id . "' />
                                    <input type='submit' value='Remove' name='remove' class='remove'>
                                </form>
                            </td>
                        </tr>";
                }
                echo "<tr>
                <td colspan='2'>
                    <button class='order-now' type='button' onclick=\"location.href='orders.php'\">Continue Shopping</button>
                </td>
                <td colspan='3'>
                Total price=".$total_price."$</td>
                <td>
                    <a href='checkaccount.php'><button class='order-now' name='order' value='Order Now'>Check Order</button></a>
                </td>
              </tr>";
            } else {
                echo "<tr><td colspan='6'>No items in the cart</td></tr>";
            }
            $_SESSION['total_price'] = $total_price;
            ?>
        </table>
    </div>
</body>
</html>
