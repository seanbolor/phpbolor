<?php

session_start();

if(isset($_POST['submit']))
{
    $_SESSION['color1'] = $_POST['color1'];
    $_SESSION['color2'] = $_POST['color2'];
    $_SESSION['color3'] = $_POST['color3'];
    $_SESSION['color4'] = $_POST['color4'];
    $_SESSION['color5'] = $_POST['color5'];

    header("Location: color_item3.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Favorite Colors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

  <div class="top-bar">
        <a href="index.php" class="back-link">
            ← Back to Menu
        </a>
    </div>

<h2>Enter Your Favorite Colors</h2>

<form method="post">

<table>

<tr>
<td>Favorite Color 1:</td>
<td><input type="text" name="color1" required></td>
</tr>

<tr>
<td>Favorite Color 2:</td>
<td><input type="text" name="color2" required></td>
</tr>

<tr>
<td>Favorite Color 3:</td>
<td><input type="text" name="color3" required></td>
</tr>

<tr>
<td>Favorite Color 4:</td>
<td><input type="text" name="color4" required></td>
</tr>

<tr>
<td>Favorite Color 5:</td>
<td><input type="text" name="color5" required></td>
</tr>

<tr>
<td colspan="2">
<input type="submit" name="submit" value="Send Colors">
</td>
</tr>

</table>

</form>

</div>

</body>
</html>