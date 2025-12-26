<?php
$sql = mysqli_connect("localhost", "root", "");
mysqli_select_db($sql, "flowers_shop");
$s = "SELECT * FROM bouquet";
$query = mysqli_query($sql, $s);

if (isset($_POST["sales"])) {
    if ($query) {
        $percentage_increase = $_POST['new_price_valentine'];
        while ($row = mysqli_fetch_array($query)) {
            if ($row['event_name'] == 'Valentine') {
                $new_price = $row["price"] * (1 + $percentage_increase / 100);
                $update_query = "UPDATE bouquet SET discount = 1,new_price = '$new_price' WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            } elseif ($row['event_name'] != 'Graduation') {
                $update_query = "UPDATE bouquet SET discount = 0,new_price = 0 WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            }
        }
    } else {
        echo "Error: " . mysqli_error($sql);
    }
}

if (isset($_POST["remove"])) {
    if ($query) {
        while ($row = mysqli_fetch_array($query)) {
            if ($row['event_name'] == 'Valentine') {
                $update_query = "UPDATE bouquet SET discount=0, new_price = '".$row["price"]."' WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            } elseif ($row['event_name'] != 'Graduation') {
                $update_query = "UPDATE bouquet SET discount = 0,new_price = 0 WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            }
        }
    } else {
        echo "Error: " . mysqli_error($sql);
    }
}

if (isset($_POST["sales_graduation"])) {
    if ($query) {
        $percentage_discount = $_POST['new_price_graduation'];
        while ($row = mysqli_fetch_array($query)) {
            if ($row['event_name'] == 'Graduation') {
                $discount = $row["price"] * (1 - $percentage_discount / 100);
                $update_query = "UPDATE bouquet SET discount = 1,new_price = '$discount' WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            } elseif ($row['event_name'] != 'Valentine') {
                $update_query = "UPDATE bouquet SET discount = 0,new_price = 0 WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            }
        }
    } else {
        echo "Error: " . mysqli_error($sql);
    }
}

if (isset($_POST["remove_graduation"])) {
    $s = "SELECT * FROM bouquet;";
    $query = mysqli_query($sql, $s);

    if ($query) {
        while ($row = mysqli_fetch_array($query)) {
            if ($row['event_name'] == 'Graduation') {
                $update_query = "UPDATE bouquet SET discount = 0, new_price = '".$row["price"]."' WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            } elseif ($row['event_name'] != 'Valentine') {
                $update_query = "UPDATE bouquet SET discount = 0, new_price = 0 WHERE bouquet_id = '".$row["bouquet_id"]."';";
                mysqli_query($sql, $update_query);
            }
        }
    } else {
        echo "Error: " . mysqli_error($sql);
    }
}
?>
<html>
<head><title>Discount Update</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
<style>
    input[type="submit"] {
        background-color: lavender;
        color: #4a4a4a;
        border: 2px solid lavender;
        padding: 15px;
        font-size: 1.1rem;
        cursor: pointer;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        box-sizing: border-box;
        display:inline-block; 
        margin-bottom: 10px;
    }
    input[type="submit"]:hover {
        background-color: rgb(99, 62, 150);
        color:white;
    }
    p {
        display:inline-block; 
        margin-right: 20px;
        font-family: 'Cinzel Decorative', serif;
        font-weight: bold;
    }
    div {
        margin-bottom: 20px;
    }
    .div1 {
        position: absolute;
        top: 200px;
        right:500px;
    }
</style>
</head>
<body>
<a href="openadmin.php">Admin Page</a>
    <div class="div1">
        <form name="form" method="POST">
            <div>
                <p>It is time for Valentine:</p>
                <label for="Percentage addition:"></label>
                <input type='text' name="new_price_valentine" id="new_valentine">
                <input type="submit" name="sales" value="Update price">
                <input type="submit" name="remove" value="Original price">
            </div>
            <div>
                <p>Graduation:</p>
                <label for="Discount%:"></label>
                <input type='text' name="new_price_graduation" id="new_graduation">
                <input type="submit" name="sales_graduation" value="Apply Discount">
                <input type="submit" name="remove_graduation" value="Remove Discount">
            </div>
        </form>
    </div>
</body>
</html>
