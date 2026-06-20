<?php
$resume = array(
    "name" => "Jeon Jung Kook",
    "position" => "Web Developer",
    "email" => "jeonjk@gmail.com",
    "phone" => "09123456789",
    "skills" => array("PHP", "HTML", "CSS", "JavaScript", "MySQL"),
    "experience" => array(
        array("company" => "Bighit Entertainment", "years" => "2 years"),
        array("company" => "Hybe", "years" => "1 year")
    ),
    "education" => array(
        array("school" => "University of the Philippines", "degree" => "BS Information Technology")
    )
);

$skillsList = $resume["skills"];
$experienceList = $resume["experience"];
$educationList = $resume["education"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="resume-header">
            <div class="profile-section">
                <div class="profile-avatar"></div>
                <div class="personal-info">
                    <h2><?php echo $resume["name"]; ?></h2>
                    <p><strong><?php echo $resume["position"]; ?></strong></p>
                    <p><strong>Email:</strong> <?php echo $resume["email"]; ?></p>
                    <p><strong>Phone:</strong> <?php echo $resume["phone"]; ?></p>
                </div>
            </div>
        </div>

        <div class="resume-menu">
            <div class="menu-item">
                <span>• Career Objective</span>
            </div>
            <div class="menu-item">
                <span>• Educational Attainment page</span>
            </div>
            <div class="menu-item">
                <span>• Skills page</span>
            </div>
            <div class="menu-item">
                <span>• Work Experience Page</span>
            </div>
        </div>

        <div class="resume-content">
            <div class="content-section">
                <h3>Career Objective</h3>
                <p>To secure a challenging position as a Web Developer where I can utilize my technical skills and contribute to innovative projects.</p>
            </div>

            <div class="content-section">
                <h3>Educational Attainment</h3>
                <table class="resume-table">
                    <tr>
                        <th>School</th>
                        <th>Degree</th>
                    </tr>
                    <?php
                    foreach ($resume["education"] as $edu) {
                        echo "<tr>";
                        echo "<td>" . $edu["school"] . "</td>";
                        echo "<td>" . $edu["degree"] . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </table>
            </div>

            <div class="content-section">
                <h3>Skills</h3>
                <ul class="skills-list">
                    <?php
                    foreach ($resume["skills"] as $skill) {
                        echo "<li>" . $skill . "</li>";
                    }
                    ?>
                </ul>
            </div>

            <div class="content-section">
                <h3>Work Experience</h3>
                <table class="resume-table">
                    <tr>
                        <th>Company</th>
                        <th>Duration</th>
                    </tr>
                    <?php
                    foreach ($resume["experience"] as $job) {
                        echo "<tr>";
                        echo "<td>" . $job["company"] . "</td>";
                        echo "<td>" . $job["years"] . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
