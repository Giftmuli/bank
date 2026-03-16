<?php
include 'dbcon.php';

?>


<a href="index.php">Home</a>
<a href="users.php">Users</a>
<a href="customers.php">Customers</a>
<a href="accounts.php">Accounts</a>

<?php
if (isset($_SESSION['username'])) {
    echo "<a href='logout.php'>Logout</a>";
}else {
    echo "<a href='login.php'>Login</a>";
}
?>
