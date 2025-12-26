<?php
session_start();
$conn = mysqli_connect("localhost", "root", "");
mysqli_select_db($conn,"flowers_shop");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<html>
<head>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
<div class="parent">
    <div class="fchild">
        <img src="signup.webp" />
    </div>
    <div class="child">
        <form name="flower_shop" method="POST" action="">
            <table>
                <tr><td class="text">Sign Up</td></tr>
                <tr><td><input type="text" name="full_name" value="" placeholder="Full Name" class="inputField" required></td></tr>
                <tr><td><div class="red" id="fullNameError"></div></td></tr>
                <tr><td><input type="text" name="username" value="" placeholder="Username" class="inputField" required></td></tr>
                <tr><td><div class="red" id="usernameError"></div></td></tr>
                <tr><td><input type="text" name="phone_nb" value="" placeholder="Phone(XX/XXXXXX)" class="inputField" required></td></tr>
                <tr><td><div class="red" id="phoneError"></div></td></tr>
                <tr><td><input type="email" name="email" value="" placeholder="Email Address" class="inputField" required></td></tr>
                <tr><td><div class="red" id="emailError"></div></td></tr>
                <tr><td><input type="password" name="create" value="" placeholder="Create Password" class="inputField" required></td></tr>
                <tr><td><div class="red" id="passwordError"></div></td></tr>
                <tr><td><input type="password" name="confirm" value="" placeholder="Confirm Password" id="confirm" class="inputField" required></td></tr>
                <tr><td><div class="red" id="confirmError"></div></td></tr>
                <tr><td><input type="submit" class="button" name="signup" value="Sign Up"></td></tr>
            </table>
            <a href="flowersdes.php" class="a1">Home Page</a>
        </form>
    </div>
</div>

<?php 
if (isset($_POST["signup"])) {
    $full_name = $_POST["full_name"];
    $username = $_POST["username"];
    $phone_nb = $_POST["phone_nb"];
    $email = $_POST["email"];
    $create = $_POST["create"];
    $confirm = $_POST["confirm"];
    $user = "user";
    $status =0;


    $hasError = false;

    if (!preg_match("/^[a-zA-Z][a-zA-Z0-9 ]*$/", $username)) {
        echo "<script>document.getElementById('usernameError').innerText = 'Username should start with a letter.';</script>";
        $hasError = true;
    }
    
    if (!preg_match("/^[0-9]{2}\/[0-9]{6}$/", $phone_nb)) {
        echo "<script>document.getElementById('phoneError').innerText = 'Phone number should be in the format XX/XXXXXX.';</script>";
        $hasError = true;
    }
    if (!preg_match("/^(?=.*[A-Za-z])[A-Za-z\d!@#$%^&(),.?\{}|<>]{8,25}$/", $create)) {
        echo "<script>document.getElementById('passwordError').innerText = 'Enter a strong password.';</script>";
        $hasError = true;
    }
       
    if (!preg_match("/\.com$/", $email)) {
        echo "<script>document.getElementById('emailError').innerText = 'Email should end with .com';</script>";
        $hasError = true;
    }
    if ($create != $confirm) {
        echo "<script>document.getElementById('confirmError').innerText = 'Passwords do not match.';</script>";
        $hasError = true;
    }

    if (!$hasError) {
        $sql = "SELECT username FROM client WHERE username='$username';";
        $query = mysqli_query($conn, $sql);

        if ($query && mysqli_num_rows($query) > 0) {
            echo "<script>document.getElementById('usernameError').innerText = 'Username already exists. Please choose a different username.';</script>";
        } else {
            $password = password_hash($create, PASSWORD_DEFAULT);
            $sql = "INSERT INTO client (full_name, username, password, phone_nb, email,status,category,address) 
                    VALUES ('$full_name', '$username', '$password', '$phone_nb', '$email',$status,'$user','')";

            $query = mysqli_query($conn, $sql);

         
            if ($query) {
                echo "hello";
                $query5 = "SELECT client_id FROM client WHERE email='$email'";
                $res = mysqli_query($conn, $query5);
                if ($res && $row = mysqli_fetch_array($res)) {
                    $client_id = $row["client_id"];
                    $_SESSION['client_id'] = $client_id;
                    header("Location: orders.php");
                    exit();
            } else {
                echo "<script>document.getElementById('fullNameError').innerText = 'An error occurred while registering. Please try again.';</script>";
            }
        }
    }
}
}
?>
</body>
</html>
