<?php

$conn = mysqli_connect("localhost", "root", "", "fa6_db");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>