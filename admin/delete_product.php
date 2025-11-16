<?php
session_start();
include('../includes/db.php');
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
}
header("Location: products.php");
exit;
?>
