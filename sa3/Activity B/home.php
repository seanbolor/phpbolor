<?php
session_start();
include("database/db.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

    <title>Home</title>
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h2>User Information</h2>

<div class="info">

<p><strong>Name</strong><br><?php echo $user['firstname']." ".$user['middlename']." ".$user['lastname']; ?></p>

<p><strong>Birthday</strong><br><?php echo $user['birthday']; ?></p>

<p><strong>Email</strong><br><?php echo $user['email']; ?></p>

<p><strong>Contact</strong><br><?php echo $user['contact']; ?></p>

</div>

<hr>

<div class="buttons">

<a class="btn" href="reset_password.php">Reset Password</a>

<a class="logout" href="logout.php">Logout</a>

</div>

</div>

</body>
</html>