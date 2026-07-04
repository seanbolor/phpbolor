<?php
session_start();

if(!isset($_SESSION['username'])){

    header("Location: login.php");
    exit();

}
?>

<!DOCTYPE html>

<html>

<head>

<title>Home</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <h2>Home Page</h2>

    <div class="result">

        <h3>Welcome!</h3>

        <p>You are logged in as <strong><?php echo $_SESSION['username']; ?></strong>.</p>

    </div>

    <div class="buttons">

        <a class="logout" href="logout.php">Logout</a>

    </div>

</div>
</body>

</html>