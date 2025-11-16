<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['order_id']) && isset($_POST['status'])){
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$order_id'");
}

header("Location: dashboard.php");
exit;
