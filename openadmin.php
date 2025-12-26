
<html>
<head>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <title>Admin Page</title>
    <link rel="stylesheet" href="openadmin.css"> 
</head>
<body>
<div class="div1">
    <h3><a href="orders.php" class="a2">Customize</a></h3>
        <fieldset style="border-radius:20px;">
            <legend><h3 style="color:rgb(109, 109, 109);  font-family: 'Cinzel Decorative', serif;"> OCCASIONS: </h3></legend> 
            <a href="birthday.php" class="a1"> Birthday</a><br>
            <a href="Valentine.php" class="a1"> Valentine</a><br>
            <a href="Graduation.php" class="a1"> Graduation  </a><br>
            <a href="Apology.php" class="a1"> Apology </a><br>
        </fieldset>
        <h3><a href="Grap&Go.php" class="a2">Grab&amp;go</a></h3>
        <h4><a href='cancel.php' class='a2'>Cancel Order</a></h4>
    </div>
    <div class="div2">
        <form name="admin" method="POST">
        <h1 style="margin-bottom:5px;">Admin Page</h1>
        <div class="button-container" style=" margin-top:10px;">
            
            <input type="submit" name="bouquet" value="Add bouquet">
            <input type="submit" name="deletebouquet" value="Delete bouquet">
            <input type="submit" name="flower" value="Add flower">
            <input type="submit" name="deleteflower" value="Delete flower">
            <input type="submit" name="stock" value="Show Stock">
            <input type="submit" name="client" value="Unblock Clients">
            <input type="submit" name="details" value="Orders Details">
            <input type="submit" name="sale" value="Sales/New-price">
    </form>
        </div>
    </div>
    <?php 
     if(isset($_POST["bouquet"])){
        header("Location:adminbouqet.php");
    }
    if(isset($_POST["deletebouquet"])){
        header("Location:deletebouquet.php");
    }

    if(isset($_POST["flower"])){
        header("Location:adminflower.php");
    }
    if(isset($_POST["deleteflower"])){
        header("Location:deleteflower.php");
    }

    if(isset($_POST["stock"])){
        header("Location:stock.php");
    }
    if(isset($_POST["client"])){
        header("Location:unblock.php");
    }
    if(isset($_POST["details"])){
        header("Location:adminorders.php");
    }
    if(isset($_POST["sale"])){
        header("Location:adminsales.php");
    }
    ?>
</body>
</html>