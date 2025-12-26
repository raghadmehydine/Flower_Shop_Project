<html>
<head>
    <title>Delete Bouquet</title>
    <style type="text/css">
        body {
            background-color: white;
            font-family: Arial, sans-serif;
            color: #333;
            padding: 20px;
        }
        img{
            width:100px;
            height:100px;
        }

        h1 {
            color: #d8b0ff;
        }

        table {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            text-align: left;
        }

        input[type="text"], input[type="file"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: rgb(205, 159, 250);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #d8b0ff;
        }
    </style>
</head>
<body>
    <?php
    $conn = mysqli_connect("localhost", "root", "");
    mysqli_select_db($conn,"flowers_shop");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
            if (isset($_POST["de_product"])) {
                $type = $_POST["type"];
                $name_product = $_POST["name_product"];
                if ($type == "Grap&Gp" || $type == "Valentine" || $type == "Graduation" || $type == "Birthday" || $type == "Apology") {
                    $sql = "DELETE FROM bouquet WHERE event_name = '$type' AND bouquet_name = '$name_product'";
                    $query = mysqli_query($conn, $sql);
                    if ($query) {
                        if (mysqli_affected_rows($conn) > 0) {
                            echo "Product deleted";
                        } else {
                            echo "Product doesn't exist";
                        }
                    } else {
                        echo "Error: Could not execute query.";
                    }
                }
            }
            
?> <form name="product" method="POST" enctype="multipart/form-data">
        <table>
            <tr><td><h1>Delete Bouquet</h1></td></tr>
            <tr><td><input type="text" name="name_product" placeholder="Product name" required></td></tr>
            <tr><td><input type="text" name="type" placeholder="Product type" required></td></tr>
            <!-- <tr><td><input type="text" name="description" placeholder="Product description" required></td></tr> -->
            <tr><td>
            <input type="submit" name="de_product" value="Delete the product">&nbsp;&nbsp;<a href="openadmin.php">Admin Page</a></td></tr>

</td></tr>
        </table>
    </form>
</body>
</html>