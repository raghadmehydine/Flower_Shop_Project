<html>
    <head>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Great+Vibes&family=Cinzel+Decorative:wght@400;700&display=swap" rel="stylesheet">
    <style>
        h1 {
    font-family:'Cinzel Decorative', serif;
    font-size: 40px;
    z-index: 1;
}

body {
    display: flex;
    justify-content:center;
    align-items:center;
    min-height: 100vh;
    background: url('log.jpg') no-repeat center center fixed;
    background-size: cover;
    overflow: hidden;
}
.contact-info {
    text-align: center;
    font-size: 50px;
    font-family:'Cinzel Decorative', serif;
    font-weight: bold;
}
p{
    height:20px;
    font-size:22px;
}
a{
    height:20px;
    font-size:22px;  
}
    </style>
    </head>
<body >
    <div>
    <h1 class="contact-info">Contact Information</h1>
    <p>Phone: +961 71912683</p>
    <p>Email: anthophiliashop2025@gmail.com</p>
    <p>Address: Lebanon,Bekaa,Zahle</p>
    <p>Working days:Monday-Saturday/9:00AM-17:00PM</p>
    <?php
    $phone="+96171912683";
    $message='Hello, I have a question';
    $encodedMessage=urldecode($message);
    $wts="https://wa.me/$phone?text=$encodedMessage";
    echo "<a href='$wts' target='_blank'>If any problem,Chat with us on WhatsApp</a><br><br>";
    ?>
    <a href="flowersdes.php">Home Page</a>
    </div>
</body>
</html>