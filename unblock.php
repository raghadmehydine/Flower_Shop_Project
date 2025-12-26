<?php
$conn = mysqli_connect("localhost", "root", "");
mysqli_select_db($conn, "flowers_shop");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stock.css">
    <title>Document</title>
</head>
<body>
    <table>
    <tr>
        <th>Client_id</th>
        <th>Client_name</th>
        <th>Username</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Status</th>
        <th>Edit status</th>
    </tr>
   
    <?php
    $q1 = "SELECT client_id, full_name, username, phone_nb, email, status FROM client";
    $res1 = mysqli_query($conn, $q1);
    if (mysqli_num_rows($res1) > 0) {
        while ($row = mysqli_fetch_assoc($res1)) {
            echo "<tr>
                <td>" . $row["client_id"] . "</td>
                <td>" . $row["full_name"] . "</td>
                <td>" . $row["username"] . "</td>
                <td>" . $row["phone_nb"] . "</td>
                <td>" . $row["email"] . "</td>
                <td>" . $row["status"] . "</td>
                <td>
                    <form method='POST' action=''>
                        <input type='hidden' name='client_id' value='" . $row["client_id"] . "'>
                        <input type='submit' name='stat' value='Unblock'>
                         <input type='submit' name='block' value='Block'>
                    </form>
                </td>
            </tr>";
        }
    }

    if (isset($_POST['stat'])) {
        $client_id = $_POST['client_id'];
        $q2 = "UPDATE client SET status = 0 WHERE client_id = $client_id";
        mysqli_query($conn, $q2);
    }
    else if (isset($_POST['block'])) {
        $client_id = $_POST['client_id'];
        $q3 = "UPDATE client SET status = 3 WHERE client_id = $client_id";
        mysqli_query($conn, $q3);
    }

    ?>
</body>
</html>