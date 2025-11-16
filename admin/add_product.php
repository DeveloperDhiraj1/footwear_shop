<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}
include('../includes/db.php');

$message = "";

if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    
    // Image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    if($image != ""){
        move_uploaded_file($tmp_name, "../uploads/".$image);
    }

    $query = "INSERT INTO products(name, description, price, image) VALUES('$name','$description','$price','$image')";
    if(mysqli_query($conn, $query)){
        $message = "Product added successfully!";
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>

<h2>Add Product</h2>
<?php if($message!="") echo "<p style='color:green;'>$message</p>"; ?>
<form method="POST" enctype="multipart/form-data">
    Name: <input type="text" name="name" required><br><br>
    Description:<br>
    <textarea name="description" rows="4" cols="50"></textarea><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    Image: <input type="file" name="image"><br><br>
    <input type="submit" name="add" value="Add Product">
</form>
<a href="dashboard.php">Back to Dashboard</a>
