<?php
include('../includes/header.php');

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user orders with product info
$query = "
    SELECT o.*, p.name AS product_name
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.user_id='$user_id'
    ORDER BY o.created_at DESC
";

$orders = mysqli_query($conn, $query);

if(!$orders){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<h2>My Orders</h2>

<?php if(mysqli_num_rows($orders) == 0){ ?>
    <p>You have not placed any orders yet.</p>
<?php } else { ?>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Order ID</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Address</th>
    <th>Phone</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
    <th>Order Status</th>
    <th>Ordered At</th>
</tr>

<?php while($row = mysqli_fetch_assoc($orders)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td>₹<?php echo $row['total_price']; ?></td>
    <td><?php echo $row['address']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['payment_method']; ?></td>
    <td><?php echo $row['payment_status']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>
<?php } ?>

<?php include('../includes/footer.php'); ?>
