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
    <link href="bootstrap-5.3.7-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="bootstrap-5.3.7-dist/js/bootstrap.min.js"></script>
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
    if (isset($_POST['save'])) {
        $username = htmlspecialchars($_POST['username'], ENT_QUOTES);
        $password = sha1($_POST['password']);
        $fullname = htmlspecialchars($_POST['fullname'], ENT_QUOTES);
        $usertype = "user";
        $sql = "INSERT INTO users(username,password,fullname,usertype) VALUES('$username','$password','$fullname','$usertype')";
        $result = mysqli_query($dbcon, $sql);
        if ($result) {
            echo "<div class='alert alert-success'>User saved successfully</div>";
        } else {
            echo "<div class='alert alert-danger'>Error saving user:</div>";
        }
    }
    ?>

    <form method="POST">
        <div class="mb-4">
            <label for="username">Username:</label>
            <input type="text" class="form-control" id="username" name="username">
        </div>
        <div class="mb-4">
            <label for="password">Password:</label>
            <input type="password" class="form-control" id="password" name="password">
        </div>
        <div class="mb-4">
            <label for="fullname">Fullname</label>
            <input type="text" class="form-control" id="fullname" name="fullname">
        </div>
        <div class="mb-4">
            <input type="submit" value="save" name="save" class="btn btn-primary">
        </div>
    </form>

    
</body>
</html>