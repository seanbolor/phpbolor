<?php
$activities = array(
    array(
        "title" => "My Fruits",
        "file" => "fruits.php",
        "description" => "Demonstrates indexed and associative arrays with a fruit database showing various fruits with their properties."
    ),
    array(
        "title" => "Resume",
        "file" => "resume.php",
        "description" => "Showcases professional resume layout using nested arrays to organize personal information, education, skills, and work experience."
    ),
    array(
        "title" => "Volume of Shapes",
        "file" => "shapes.php",
        "description" => "Calculates volumes of different 3D shapes using mathematical functions and demonstrates geometric computations."
    )
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SA2 - PHP Arrays and Predefined Functions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="landing-hero">
            <h1>SA2 Laboratory Activities</h1>
            <p><strong>PHP Arrays and Predefined Functions</strong></p>
            <p>Explore three interactive demonstrations of PHP array manipulation and built-in functions</p>
        </div>

        <div class="activities-grid">
            <?php foreach ($activities as $activity): ?>
            <div class="activity-card">
                <h2><?php echo $activity["title"]; ?></h2>
                <p><?php echo $activity["description"]; ?></p>
                <a href="<?php echo $activity["file"]; ?>" class="visit-link">Visit Activity</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
