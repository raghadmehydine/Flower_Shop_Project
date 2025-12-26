<?php
$conn = mysqli_connect("localhost", "root", "");
mysqli_select_db($conn,"flowers_shop");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["flower_id"]) && isset($_POST["color_id"])) {
    $flower_id = $_POST["flower_id"];
    $color_id = $_POST["color_id"];
    $stock = $_POST['stock'];
    $q4 = "UPDATE havecolor SET stock_quantity = stock_quantity + $stock WHERE flower_id = '$flower_id' AND color_id = '$color_id'";
    $result = mysqli_query($conn, $q4);

    if (!$result) {
        echo "Error updating stock quantity: " . mysqli_error($conn);
    } 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stock.css">
    <title>Flower Stock</title>
</head>
<body>
<div><a href="openadmin.php" class="a1">Home Admin</a></div>
<div class="container">
    <table border="1">
    <tr>
        <th>Image</th>
        <th>Color</th>
        <th>Quantity</th>
        <th>Stock</th>
        <th>Add-Stock</th>
    </tr>

    <?php
    $q1 = "SELECT h.image, h.flower_id, h.stock_quantity, c.color_name, h.color_id
           FROM havecolor h 
           JOIN color c ON h.color_id = c.color_id";
    $res1 = mysqli_query($conn, $q1);

    if (mysqli_num_rows($res1) > 0) {
        while ($row = mysqli_fetch_assoc($res1)) {
            if ($row["stock_quantity"] == 0) {
                $text = "OUT OF STOCK";
                $color = "red";
            } elseif ($row["stock_quantity"] <= 10) {
                $text = "ALMOST RUNNING OUT";
                $color = "orange";
            } else {
                $text = "IN STOCK";
                $color = "green";
            }

            echo "<tr>
                    <td><img src='" . $row["image"] . "' width='50'></td>
                    <td>" . $row["color_name"] . "</td>
                    <td>" . $row["stock_quantity"] . "</td>
                    <td><input type='text' value='" . $text . "' style='color: $color;' disabled></td>
                    <td>
                        <form method='POST' action=''>
                            <input type='hidden' name='flower_id' value='" . $row["flower_id"] . "'>
                            <input type='hidden' name='color_id' value='" . $row["color_id"] . "'>
                            <input type='text' name='stock' style='width:50px;'>
                            <button type='submit'>Add</button>
                        </form>
                    </td>
                </tr>";
        }
    }
    ?>
    </table>
</div>
</body>
</html>