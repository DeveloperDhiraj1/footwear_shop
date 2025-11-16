<?php
session_start();
include('../includes/db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Footwear Shop</title>
</head>
<body>
<?php
if(isset($_SESSION['user_name'])){
    echo "<h2>Welcome, " . $_SESSION['user_name'] . "</h2>";
    echo "<a href='logout.php'>Logout</a>";
} else {
    echo "<h2>You are not logged in.</h2>";
    echo "<a href='login.php'>Login</a> | <a href='register.php'>Register</a>";
}
?>
</body>
</html>
