<html>
<head>
    <title>Add A New Product</title>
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

    if (isset($_POST["ad_product"])) {
        $name_product = $_POST["name_product"];
        $type = $_POST["type"];
        $description = $_POST["description"];
        $price = $_POST["price"];
        $discount = "0";
        $file = $_FILES["fichier"];
        $filePath = basename($file['name']);
        $fileType = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if ($fileType != "jpg" && $fileType != "jpeg" && $fileType != "png") {
            echo "Error: Only JPG, JPEG, and PNG files are allowed.";
        } else {
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                   if($type=="Grap&Gp" || $type=="Valentine" || $type=="Graduation" || $type=="Birthday" || $type=="Apology"){
                    $sql = "INSERT INTO bouquet(event_name, bouquet_name, description, price, image,discount,new_price) VALUES ('$type', '$name_product', '$description', '$price','$filePath',$discount,0)";
                    $query = mysqli_query($conn, $sql);
                    
                    
                    if ($query) {
                        echo "Product added successfully!";
                    } else {
                        echo "Error adding product: " . mysqli_error($conn);
                    }
            }}}}
?> <form name="product" method="POST" enctype="multipart/form-data">
        <table>
            <tr><td><h1>Add A New Product</h1></td></tr>
            <tr><td><input type="text" name="name_product" placeholder="Product name" required></td></tr>
            <tr><td><input type="text" name="type" placeholder="Product type" required></td></tr>
            <tr><td><input type="text" name="description" placeholder="Product description" required></td></tr>
            <tr><td><input type="text" name="price" placeholder="Price" required></td></tr>
            <tr><td><input type="hidden" name="MAX_FILE_SIZE" value="1024000"><input type="file" name="fichier" required></td></tr>
            <tr><td><input type="submit" name="ad_product" value="Add the product">&nbsp;&nbsp;<a href="openadmin.php">Admin Page</a></td></tr>
        </table>
    </form>
</body>
</html>