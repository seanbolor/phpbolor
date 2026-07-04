<?php
session_start();
include("database/db.php");

$message = "";
$username = "";
$password = "";

if(isset($_SESSION['username'])){
    header("Location: home.php");
    exit();
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['username'] = $user['username'];

            header("Location: home.php");
            exit();
        }
    }

    $message = "Invalid Username or Password.";
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

<label>Username</label>
<input
type="text"
name="username"
value="<?php echo htmlspecialchars($username); ?>"
required>

<label>Password</label>
<input
type="password"
name="password"
required>

<br><br>

<input type="submit" name="login" value="Login">

</form>

<p class="error"><?php echo $message; ?></p>

</div>

</body>

</html>