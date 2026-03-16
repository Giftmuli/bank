<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!--link bootstrap-->
    <link href="bootstrap 5.3.7-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap 5.3.7-dist/js/bootstrap.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bank ltd</title>
</head>
<body>
    <?php
    include 'links.php';
    ?>
    <h1>Welcome to My Bank ltd</h1>
    <p>Your trusted partner in financial services</p>
    <?php
    if (isset($_SESSION['username'])) {
        echo "<div class='alert alert-success'>
        Welcome " . $_SESSION['fullname'] . " (" . $_SESSION['usertype'],")</div>";
    } else {
        echo "<div class='alert alert-info'>
        Please <a href='login.php'>login</a> to access your account</div>";
    }
    ?>


    
</body>
</html>