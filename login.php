<?php
session_start();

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
    <div class="container">
        <h1>Welcome to My Bank ltd</h1>
        <p>Your trusted partner in financial services</p>
        <?php
        if (isset($_POST['login'])) {
            $username = htmlspecialchars($_POST['username'], ENT_QUOTES);
            $password = sha1($_POST['password']);
            $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
            $result = mysqli_query($dbcon, $sql);
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_array($result);
                $_SESSION['username'] = $row['username'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['usertype'] = $row['usertype'];
                header("Location: index.php");
            } else {
                echo "<div class='alert alert-danger'>Invalid username or password</div>";
            }
        }


        ?>
        <!--login form-->
        <form method="post">
            <div class="mb-4">
                <label for="username">Username:</label>
                <input type="text" class="form-control" name="username">
            </div>
            <div class="mb-4">
                <label for="password">Password:</label>
                <input type="password" class="form-control" name="password">
            </div>
            <div class="mb-3">
                <input type="submit" value="Login" name="login" class="btn btn-primary">
            </div>
        </form>
    </div>
    
</body>
</html>