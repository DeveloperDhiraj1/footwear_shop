<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}
include('../includes/db.php');

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>All Products</h2>
<a href="add_product.php">Add New Product</a><br><br>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Price</th>
    <th>Image</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['description']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td>
        <?php if($row['image']!=""){ ?>
            <img src="../uploads/<?php echo $row['image']; ?>" width="50">
        <?php } ?>
    </td>
    <td>
        <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a> | 
        <a href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
    </td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
