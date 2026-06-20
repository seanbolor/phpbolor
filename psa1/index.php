<?php
    $firstname = "Sean Liam Alfafara";
    $lastname = "Bolor";
    $role = "BSIT-WMA Student";
    $email = "bolorseanliam1026@gmail.com";
    $phone = "+63 968 540 2085";
    $location = "Paranaque City, Philippines";

    $about = "Aspiring Web and Mobile Developer with a passion for creating innovative and user-friendly applications. With a strong foundation in programming languages such as HTML, CSS, JavaScript, and Python, I am eager to contribute my skills and creativity to the tech industry. I am committed to continuous learning and growth, always seeking new challenges to enhance my abilities and make a positive impact in the world of technology.";
    $skills = ["HTML", "CSS", "JavaScript", "Python", "React", "Node.js"];
    $languages = ["English", "Filipino"];
    $hobbies = ["Gaming", "Cooking","Billiards"];

    $education = [
        [
            "degree" => "Bachelor of Science in Information Technology",
            "institution" => "FEU Institute of Technology",
            "year" => "2024 - Present"
        ],
        [
            "degree" => "Bachelor of Science in Medical Technology",
            "institution" => "National University",
            "year" => "2023 - 2024"
        ],
        [
            "degree" => "Bachelor of Science in Medical Technology",
            "institution" => "Far Eastern University",
            "year" => "2021 - 2023"
        ],
    ];

    $certifications = [
        [
            "name" => "HTML and CSS",
            "issuer" => "Certiport",
            "year" => "2025"
        ],
        [
            "name" => "Java",
            "issuer" => "Certiport",
            "year" => "2025"
        ],
        [
            "name" => "Python",
            "issuer" => "Certiport",
            "year" => "2026"
        ],
        [
            "name" => "JavaScript",
            "issuer" => "Certiport",
            "year" => "2026"
        ],
    ];

    $organizations = [
        [
            "name" => "FIT iTamaraws Esports Club",
            "position" => "Member",
            "year" => "2024 - 2025"
        ],
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume - <?php echo $firstname . ' ' . $lastname; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="resume-container">
        <aside class="sidebar">
            <div class="photo-circle">
                <img src="picture.jpg" alt="<?php echo $firstname . ' ' . $lastname; ?>">
            </div>
            <div class="sidebar-section">
                <h2>Contact</h2>
                <p><strong>Address</strong><br><?php echo $location; ?></p>
                <p><strong>Phone</strong><br><?php echo $phone; ?></p>
                <p><strong>Email</strong><br><?php echo $email; ?></p>
            </div>

            <div class="sidebar-section">
                <h2>Skills</h2>
                <ul>
                    <?php foreach ($skills as $skill) : ?>
                        <li><?php echo $skill; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-section">
                <h2>Languages</h2>
                <ul>
                     <?php foreach ($languages as $language) : ?>
                        <li><?php echo $language; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-section">
                <h2>Hobbies</h2>
                <ul>
                    <?php foreach ($hobbies as $hobby) : ?>
                        <li><?php echo $hobby; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>

        <main class="content">
            <header class="header">
                <div>
                    <h1><?php echo $firstname . ' ' . $lastname; ?></h1>
                    <p class="subtitle"><?php echo $role; ?></p>
                </div>
            </header>

            <section class="section">
                <div class="section-title">
                    <h2>Profile Summary</h2>
                    <div class="section-underline"></div>
                </div>
                <p><?php echo $about; ?></p>
            </section>



            <section class="section split-grid">
                <div>
                    <div class="section-title">
                        <h2>Education</h2>
                        <div class="section-underline"></div>
                    </div>
                    <?php foreach ($education as $edu) : ?>
                        <div class="item-block">
                            <h3><?php echo $edu['degree']; ?></h3>
                            <p class="subtext"><?php echo $edu['institution']; ?> <span><?php echo $edu['year']; ?></span></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div>
                    <div class="section-title">
                        <h2>Certifications</h2>
                        <div class="section-underline"></div>
                    </div>
                    <?php foreach ($certifications as $cert) : ?>
                        <div class="item-block">
                            <h3><?php echo $cert['name']; ?></h3>
                            <p class="subtext"><?php echo $cert['issuer']; ?> <span><?php echo $cert['year']; ?></span></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="section">
                <div class="section-title">
                    <h2>Organizations</h2>
                    <div class="section-underline"></div>
                </div>
                <?php foreach ($organizations as $org) : ?>
                    <div class="item-block">
                        <h3><?php echo $org['name']; ?></h3>
                        <p class="subtext"><?php echo $org['position']; ?> <span><?php echo $org['year']; ?></span></p>
                    </div>
                <?php endforeach; ?>
            </section>
        </main>
    </div>
</body>
</html>
