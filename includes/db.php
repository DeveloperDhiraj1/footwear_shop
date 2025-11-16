<?php
$host = "127.0.0.1";
$port = 3310; // XAMPP custom port
$user = "root";
$pass = "";
$dbname = "footwear_db";

$conn = mysqli_connect($host, $user, $pass, $dbname, $port);
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
