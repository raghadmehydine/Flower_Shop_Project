<html>
<head>
    <title>Add A New Customize Product</title>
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

if (isset($_POST["add_product"])) {
    $name_product = $_POST["name_product"];
    $color = $_POST["color"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $file = $_FILES["fichier"];
    $filePath = basename($file['name']);
    $fileType = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    
    if ($fileType != "jpg" && $fileType != "jpeg" && $fileType != "png") {
        echo "Error: Only JPG, JPEG, and PNG files are allowed.";
    } else {
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $sql = "SELECT color_id FROM color WHERE color_name = '".$color."';";
            $query = mysqli_query($conn, $sql);

            if (mysqli_num_rows($query) == 0) {
                $sql1 = "INSERT INTO color(color_name) VALUES ('".$color."');";
                $query1 = mysqli_query($conn, $sql1);
                $color_id = mysqli_insert_id($conn);
            } else {
                $row = mysqli_fetch_array($query);
                $color_id = $row['color_id'];
            }
            $sql2 = "INSERT INTO flower(name, price) VALUES ('".$name_product."', '".$price."');";
            $query2 = mysqli_query($conn, $sql2);
            $flower_id = mysqli_insert_id($conn); 
            $sql3 = "INSERT INTO havecolor(color_id, flower_id, image, description, stock_quantity) 
                     VALUES ('".$color_id."', '".$flower_id."', '".$filePath."', '".$description."', '".$stock."');";
            $query3 = mysqli_query($conn, $sql3);

            if (!$query3) {
                die("Error with SQL query 3: " . mysqli_error($conn));
            }
        }
    }
}
// if(isset($_POST["delete_product"])) {
//     $name_product = $_POST["name_product"];
//     $color = $_POST["color"];
//     $sql = "
//         SELECT f.flower_id, c.color_id 
//         FROM flower f 
//         JOIN havecolor h ON f.flower_id = h.flower_id 
//         JOIN color c ON c.color_id = h.color_id 
//         WHERE f.name = '".$name_product."' AND c.color_name = '".$color."';
//     ";
//     $query = mysqli_query($conn, $sql);

//     if (mysqli_num_rows($query) > 0) {
//         $row = mysqli_fetch_assoc($query);
//         $flower_id = $row['flower_id'];
//         $color_id = $row['color_id'];
//         $deleteSql1 = "DELETE FROM havecolor WHERE flower_id = '".$flower_id."' AND color_id = '".$color_id."';";
//         $deleteQuery1 = mysqli_query($conn, $deleteSql1);

//         if (!$deleteQuery1) {
//             die("Error with SQL delete query 1: " . mysqli_error($conn));
//         }
//         $deleteSql2 = "DELETE FROM flower WHERE flower_id = '".$flower_id."' AND NOT EXISTS (SELECT 1 FROM havecolor WHERE flower_id = '".$flower_id."');";
//         $deleteQuery2 = mysqli_query($conn, $deleteSql2);

//         if (!$deleteQuery2) {
//             die("Error with SQL delete query 2: " . mysqli_error($conn));
//         }
//         $deleteSql3 = "DELETE FROM color WHERE color_id = '".$color_id."' AND NOT EXISTS (SELECT 1 FROM havecolor WHERE color_id = '".$color_id."');";
//         $deleteQuery3 = mysqli_query($conn, $deleteSql3);

//         if (!$deleteQuery3) {
//             die("Error with SQL delete query 3: " . mysqli_error($conn));
//         }

//         echo "Product and associated color have been deleted successfully.";
//     } else {
//         echo "The specified product and color combination does not exist.";
//     }
// }

?>

<form name="product" method="POST" enctype="multipart/form-data">
<table>
    <tr><td><h1>Add A New Customize Product</h1></td></tr>
    <tr><td><input type="text" name="name_product" placeholder="Product name" required></td></tr>
    <tr><td><input type="text" name="color" placeholder="color" required></td></tr>
    <tr><td><input type="text" name="description" placeholder="Product description" required></td></tr>
    <tr><td><input type="text" name="price" placeholder="Price" required></td></tr>
    <tr><td><input type="text" name="stock" placeholder="Stock quantity" required></td></tr>
    <tr><td><input type="hidden" name="MAX_FILE_SIZE" value="1024000"><input type="file" name="fichier" required></td></tr>
    <tr><td><input type="submit" name="add_product" value="Add the product"></td>
</tr>
</table>
</form>
</body>
</html>