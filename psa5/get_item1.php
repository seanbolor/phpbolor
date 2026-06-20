<!DOCTYPE html>
<html>
<head>
    <title>GET Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

  <div class="top-bar">
        <a href="index.php" class="back-link">
            ← Back to Menu
        </a>
    </div>

<h2>Personal Information (GET)</h2>

<form method="get">

<table>

<tr>
<td>First Name:</td>
<td><input type="text" name="fname"></td>
</tr>

<tr>
<td>Middle Name:</td>
<td><input type="text" name="mname"></td>
</tr>

<tr>
<td>Last Name:</td>
<td><input type="text" name="lname"></td>
</tr>

<tr>
<td>Date of Birth:</td>
<td><input type="text" name="dob"></td>
</tr>

<tr>
<td>Address:</td>
<td><input type="text" name="address"></td>
</tr>

<tr>
<td colspan="2">
<input type="submit" value="Submit">
</td>
</tr>

</table>

</form>

<?php

if(isset($_GET['fname']))
{
    echo "<div class='output'>";

    echo "First Name: ".$_GET['fname']."<br>";
    echo "Middle Name: ".$_GET['mname']."<br>";
    echo "Last Name: ".$_GET['lname']."<br>";
    echo "Date of Birth: ".$_GET['dob']."<br>";
    echo "Address: ".$_GET['address'];

    echo "</div>";
}

?>

</div>

</body>
</html>