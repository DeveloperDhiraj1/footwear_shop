<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// Fetch all orders
$orders = mysqli_query($conn, "
    SELECT o.id, o.quantity, o.total_price, o.status, o.created_at, u.name AS user_name, p.name AS product_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN products p ON o.product_id = p.id
    ORDER BY o.created_at DESC
");
?>

<h2>Admin Dashboard</h2>
<p>Welcome, <?php echo $_SESSION['admin_name']; ?> | <a href="logout.php">Logout</a></p>

<h3>All Orders</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Order ID</th>
    <th>User</th>
    <th>Product</th>
    <th>Quantity</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Update Status</th>
    <th>Ordered At</th>
</tr>

<?php while($row = mysqli_fetch_assoc($orders)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_name']; ?></td>
    <td><?php echo $row['product_name']; ?></td>
    <td><?php echo $row['quantity']; ?></td>
    <td>₹<?php echo $row['total_price']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <form method="POST" action="update_order.php">
            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
            <select name="status">
                <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                <option value="Shipped" <?php if($row['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                <option value="Delivered" <?php if($row['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
            </select>
            <input type="submit" value="Update">
        </form>
    </td>
    <td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>
</table>
