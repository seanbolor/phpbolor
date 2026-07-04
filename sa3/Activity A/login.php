<?php
session_start();

if(isset($_SESSION['username'])){

    header("Location: home.php");
    exit();

}

$correctUsername = "Chris01";
$correctPassword = "12345";

$username = "";
$password = "";
$message = "";

if(isset($_COOKIE['username'])){
    $username = $_COOKIE['username'];
}

if(isset($_COOKIE['password'])){
    $password = $_COOKIE['password'];
}

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == $correctUsername && $password == $correctPassword){

        $_SESSION['username'] = $username;

        if(isset($_POST['remember'])){

            setcookie("username",$username,time()+86400,"/");
            setcookie("password",$password,time()+86400,"/");

        }else{

            setcookie("username","",time()-3600,"/");
            setcookie("password","",time()-3600,"/");

        }

        header("Location: home.php");
        exit();

    }else{

        $message = "Invalid Username or Password.";

    }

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

<form method="POST">

    <label for="username">Username</label>
    <input
        type="text"
        id="username"
        name="username"
        value="<?php echo htmlspecialchars($username); ?>"
        required>

    <label for="password">Password</label>
    <input
        type="password"
        id="password"
        name="password"
        value="<?php echo htmlspecialchars($password); ?>"
        required>

    <div class="remember">

        <input
            type="checkbox"
            id="remember"
            name="remember">

        <label for="remember">Remember Me</label>

    </div>

    <input type="submit" name="login" value="Login">

</form>
</form>

<p class="error"><?php echo $message; ?></p>

</div>

</body>

</html>