<?php
session_start();
include('../includes/db.php');

// Check admin session
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// Update order status or payment status
if(isset($_POST['update_order'])){
    $order_id = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $new_payment_status = mysqli_real_escape_string($conn, $_POST['payment_status']);

    mysqli_query($conn, "UPDATE orders SET status='$new_status', payment_status='$new_payment_status' WHERE id='$order_id'");
    $message = "Order updated successfully!";
}

// Fetch all orders with product and user info
$query = "
    SELECT o.*, p.name AS product_name, u.name AS user_name
    FROM orders o
    JOIN products p ON o.product_id = p.id
    JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
";

$orders = mysqli_query($conn, $query);

if(!$orders){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<h2>All Orders</h2>
<?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Order ID</th>
    <th>User</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Address</th>
    <th>Phone</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
    <th>Order Status</th>
    <th>Ordered At</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($orders)){ ?>
<tr>
    <form method="POST">
        <td>
            <?php echo $row['id']; ?>
            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
        </td>
        <td><?php echo $row['user_name']; ?></td>
        <td><?php echo $row['product_name']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td>₹<?php echo $row['total_price']; ?></td>
        <td><?php echo $row['address']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['payment_method']; ?></td>
        <td>
            <select name="payment_status">
                <option value="Pending" <?php if($row['payment_status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Done" <?php if($row['payment_status']=='Done') echo 'selected'; ?>>Done</option>
            </select>
        </td>
        <td>
            <select name="status">
                <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Shipped" <?php if($row['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                <option value="Delivered" <?php if($row['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
            </select>
        </td>
        <td><?php echo $row['created_at']; ?></td>
        <td><input type="submit" name="update_order" value="Update"></td>
    </form>
</tr>
<?php } ?>
</table>
