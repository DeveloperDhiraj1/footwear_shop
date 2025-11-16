<?php
// Start session only if not already started
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Include database connection
include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Footwear Shop</title>
    <style>
        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        nav a:hover {
            color: #007BFF;
        }
        body {
            font-family: Arial, sans-serif;
        }
        hr {
            margin: 10px 0;
        }
    </style>
</head>
<body>
<nav>
    <a href="index.php">Home</a> | 
    <?php if(isset($_SESSION['user_id'])) { ?>
        <a href="order.php">Place Order</a> |
        <a href="my_orders.php">My Orders</a> |
        <a href="logout.php">Logout</a>
    <?php } else { ?>
        <a href="login.php">Login</a> |
        <a href="register.php">Register</a> |
        <a href="forgot_password.php">Forgot Password</a>
    <?php } ?>
</nav>
<hr>
