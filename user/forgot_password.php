<?php
include('../includes/header.php');

$message = "";

if(isset($_POST['send'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($result) == 1){
        $temp_pass = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 8);
        $hashed_pass = password_hash($temp_pass, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed_pass' WHERE email='$email'");
        $message = "Temporary password: $temp_pass (use it to login and change your password)";
    } else {
        $message = "Email not found!";
    }
}
?>

<h2>Forgot Password</h2>
<?php if($message!="") echo "<p style='color:green;'>$message</p>"; ?>
<form method="POST">
    Enter your registered email: <input type="email" name="email" required><br><br>
    <input type="submit" name="send" value="Send Temporary Password">
</form>
<a href="login.php">Back to Login</a>

<?php include('../includes/footer.php'); ?>
