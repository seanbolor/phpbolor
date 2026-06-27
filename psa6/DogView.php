<?php
include("db.php");

$sql = "SELECT * FROM dogs";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

$count = 1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dog View</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-nav">
    <a href="index.php" class="back-btn">← Back to Home</a>
</div>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="box">
    <h2>Dog <?php echo $count; ?></h2>

    <p><strong>Name:</strong> <?php echo $row['d_name']; ?></p>
    <p><strong>Breed:</strong> <?php echo $row['d_breed']; ?></p>
    <p><strong>Age:</strong> <?php echo $row['d_age']; ?></p>
    <p><strong>Address:</strong> <?php echo $row['d_add']; ?></p>
    <p><strong>Color:</strong> <?php echo $row['d_color']; ?></p>
    <p><strong>Height:</strong> <?php echo $row['d_height']; ?></p>
    <p><strong>Weight:</strong> <?php echo $row['d_weight']; ?></p>

</div>

<?php $count++; } ?>

</body>
</html>