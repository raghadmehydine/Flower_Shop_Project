<html>
<head>
    <title>Delete Customize Product</title>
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
if(isset($_POST["delete_product"])) {
    $name_product = $_POST["name_product"];
    $color = $_POST["color"];
    $sql = "
        SELECT f.flower_id, c.color_id 
        FROM flower f 
        JOIN havecolor h ON f.flower_id = h.flower_id 
        JOIN color c ON c.color_id = h.color_id 
        WHERE f.name = '".$name_product."' AND c.color_name = '".$color."';
    ";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $flower_id = $row['flower_id'];
        $color_id = $row['color_id'];
        $deleteSql1 = "DELETE FROM havecolor WHERE flower_id = '".$flower_id."' AND color_id = '".$color_id."';";
        $deleteQuery1 = mysqli_query($conn, $deleteSql1);
        if (!$deleteQuery1) {
            die("Error with SQL delete query 1: " . mysqli_error($conn));
        }
       else{
        $f="DELETE FROM flower WHERE flower_id ='".$flower_id."'";
        mysqli_query($conn,$f);
        echo "Product and associated color have been deleted successfully.";}
    }

}?>
<form name="product" method="POST" enctype="multipart/form-data">
<table>
    <tr><td><h1>Delete Flower</h1></td></tr>
    <tr><td><input type="text" name="name_product" placeholder="Product name" required></td></tr>
    <tr><td><input type="text" name="color" placeholder="color" required></td></tr>
    <tr><td><input type="submit" name="delete_product" value="Delete the product">&nbsp;&nbsp;<a href="openadmin.php">Admin Page</a></td></tr>
</tr>
</table>
</form>
</body>
</html>