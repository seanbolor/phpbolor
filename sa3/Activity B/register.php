<?php

include("database/db.php");

$message = "";

if(isset($_POST['submit'])){

    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    $birthday = $_POST['birthday'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    if($password == $confirm){

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users
        (firstname,middlename,lastname,username,password,birthday,email,contact)

        VALUES

        ('$firstname','$middlename','$lastname','$username','$password','$birthday','$email','$contact')";

        if(mysqli_query($conn,$sql)){

            $message = "Registration Successful!";

        }else{

            $message = "Username already exists.";

        }

    }else{

        $message = "Password and Confirm Password are not the same.";

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Register</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

<h2>Registration Form</h2>

<form method="POST">

<label>First Name</label>
<input type="text" name="firstname" required>

<label>Middle Name</label>
<input type="text" name="middlename" required>

<label>Last Name</label>
<input type="text" name="lastname" required>

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<label>Confirm Password</label>
<input type="password" name="confirm" required>

<label>Birthday</label>
<input type="date" name="birthday" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Contact Number</label>
<input type="text" name="contact" required>

<input type="submit" name="submit" value="Register">

</form>

<p><?php echo $message; ?></p>

<br>

<a href="login.php">Already have an account? Login</a>

</div>

</body>

</html>