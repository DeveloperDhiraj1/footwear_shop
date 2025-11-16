<?php
session_start();
include('../includes/db.php');

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // For simplicity, assume admin credentials are stored in `admin` table with hashed passwords
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    if(mysqli_num_rows($result) == 1){
        $admin = mysqli_fetch_assoc($result);
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "Username not found!";
    }
}
?>

<h2>Admin Login</h2>
<?php if(isset($message)) echo "<p style='color:red;'>$message</p>"; ?>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" name="login" value="Login">
</form>
