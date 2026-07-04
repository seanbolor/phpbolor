<?php
session_start();
include("database/db.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$message = "";

$username = $_SESSION['username'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if(isset($_POST['reset'])){

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Check current password
    if(password_verify($current, $user['password'])){

        // Check if new passwords match
        if($new == $confirm){

            $newPassword = password_hash($new, PASSWORD_DEFAULT);

            mysqli_query($conn,
            "UPDATE users SET password='$newPassword' WHERE username='$username'");

            $message = "<p style='color:green;'>Password updated successfully.</p>";

        }else{

            $message = "<p style='color:red;'>New Password and Re-enter New Password should be the same.</p>";

        }

    }else{

        $message = "<p style='color:red;'>Current password is not the same with the old password.</p>";

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Reset Password</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h2>Reset Password</h2>

<form method="POST">

<label>Current Password</label>
<input type="password" name="current_password" required>

<label>New Password</label>
<input type="password" name="new_password" required>

<label>Re-enter New Password</label>
<input type="password" name="confirm_password" required>

<br><br>

<input type="submit" name="reset" value="Reset Password">

</form>

<br>

<?php echo $message; ?>

<br>

<a href="home.php">Back to Home</a>

</div>

</body>

</html>