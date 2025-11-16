<?php
include('../includes/header.php');

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Handle order submission
if(isset($_POST['place_order'])){
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Fetch product price
    $product = mysqli_query($conn, "SELECT price FROM products WHERE id='$product_id'");
    $p = mysqli_fetch_assoc($product);
    $total_price = $p['price'] * $quantity;

    $user_id = $_SESSION['user_id'];
    $status = 'Pending';
    $created_at = date('Y-m-d H:i:s');
    $payment_status = 'Pending'; // Default

    // Insert order
    mysqli_query($conn, "INSERT INTO orders(user_id, product_id, quantity, total_price, status, created_at, address, phone, payment_method, payment_status)
        VALUES('$user_id', '$product_id', '$quantity', '$total_price', '$status', '$created_at', '$address', '$phone', '$payment_method', '$payment_status')");

    // Get inserted order ID
    $order_id = mysqli_insert_id($conn);

    // Online payment simulation
    if($payment_method == 'Online'){
        // Simulate payment success
        mysqli_query($conn, "UPDATE orders SET payment_status='Done' WHERE id='$order_id'");
        $message = "Order placed successfully! Online payment completed.";
    } else {
        $message = "Order placed successfully! Please pay on delivery.";
    }
}

// Fetch products for dropdown
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY name ASC");
?>

<h2>Place Your Order</h2>
<?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>

<form method="POST">
    <label>Product:</label>
    <select name="product_id" required>
        <option value="">--Select Product--</option>
        <?php while($row = mysqli_fetch_assoc($products)){ ?>
            <option value="<?php echo $row['id']; ?>">
                <?php echo $row['name'].' - ₹'.$row['price']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" min="1" value="1" required><br><br>

    <label>Delivery Address:</label>
    <textarea name="address" rows="3" required></textarea><br><br>

    <label>Phone:</label>
    <input type="text" name="phone" required><br><br>

    <label>Payment Method:</label>
    <select name="payment_method" required>
        <option value="COD">Cash on Delivery</option>
        <option value="Online">Online Payment</option>
    </select><br><br>

    <input type="submit" name="place_order" value="Place Order">
</form>

<?php include('../includes/footer.php'); ?>
