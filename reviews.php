<?php
$sql=mysqli_connect("localhost","root","");
mysqli_select_db($sql,"flowers_shop");
if(!$sql){
    die("Query failed: " . mysqli_error($sql));
}
$reviews="SELECT review.client_id,review.comment,review.rating,client.full_name FROM review
         JOIN client ON client.client_id=review.client_id";
$query=mysqli_query($sql,$reviews);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Great+Vibes&family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="reviews.css">
    <title>Document</title>
</head>
<body  style="overflow-y:auto;">
    <div class="comments">
    <div class="first">Users Comments</div>
    <div class="second"><?php
    $c=1;
    if($query){
    while($row=mysqli_fetch_array($query)){
    $name=$row["full_name"];
    $comment=$row["comment"];
    echo $c . "." .$name.":".$comment."<br>";
    $c++;
   }
   }
   else{
   die("Comment failed: " . mysqli_error($sql));
   }
    ?></div></div>
    <div class="third">
    <div class="rate">User Ratings</div>
    <?php
    echo "<div>5 Stars</div>";
// Query for 5-star ratings
$q5 = "SELECT COUNT(*) as total_ratings FROM review WHERE rating = 5";
$query1 = mysqli_query($sql, $q5);
if ($query1) {
    $row = mysqli_fetch_assoc($query1);
    $total_ratings = $row['total_ratings'];
    echo '<progress class="red" value="' . $total_ratings . '" max="100"></progress>' . $total_ratings . '% <br>';
}
echo "<div>4 Stars</div>";
// Query for 4-star ratings
$q4 = "SELECT COUNT(*) as rate FROM review WHERE rating = 4";
$query2 = mysqli_query($sql, $q4);
if ($query2) {
    $row = mysqli_fetch_assoc($query2);
    $total = $row['rate'];
    echo '<progress class="blue" value="' . $total . '" max="100"></progress>' . $total . '% <br>';
}
echo "<div>3 Stars</div>";
// Query for 3-star ratings
$q3 = "SELECT COUNT(*) as rate3 FROM review WHERE rating = 3";
$query3 = mysqli_query($sql, $q3);
if ($query3) {
    $row = mysqli_fetch_assoc($query3);
    $rate3 = $row['rate3'];
    echo '<progress class="green" value="' . $rate3 . '" max="100"></progress>' . $rate3 . '% <br>';
}
echo "<div>2 Stars</div>";
// Query for 2-star ratings
$q2 = "SELECT COUNT(*) as rate2 FROM review WHERE rating = 2";
$query4 = mysqli_query($sql, $q2);
if ($query4) {
    $row = mysqli_fetch_assoc($query4); 
    $rate2 = $row['rate2'];
    echo '<progress class="purple" value="' . $rate2 . '" max="100"></progress>' . $rate2 . '% <br>';
}
echo "<div>1 Stars</div>";
// Query for 1-star ratings
$q1 = "SELECT COUNT(*) as rate1 FROM review WHERE rating = 1";
$query5= mysqli_query($sql, $q1);
if ($query5) {
    $row = mysqli_fetch_assoc($query5);
    $rate1 = $row['rate1'];
    echo '<progress class="pink" value="' . $rate1 . '" max="100"></progress>' . $rate1 . '% <br><br>';
}
?>
 <a href="flowersdes.php">Home Page</a>
    </div>
</body>
</html>