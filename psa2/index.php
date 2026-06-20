<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - PSA2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="menu-container">
        <h1>Technical Formative Assessment 2</h1>
        <div class="menu-options">
            <a href="?page=grade" class="menu-btn">Grade Calculator</a>
            <a href="?page=combination" class="menu-btn">Combination</a>
            <a href="?page=conversion" class="menu-btn">Conversion</a>
        </div>
    </div>

    <?php
        $page = isset($_GET['page']) ? $_GET['page'] : '';
        
        if ($page === 'grade' && file_exists('grade.php')) {
            include 'grade.php';
        } elseif ($page === 'combination' && file_exists('combination.php')) {
            include 'combination.php';
        } elseif ($page === 'conversion' && file_exists('conversion.php')) {
            include 'conversion.php';
        }
    ?>
</body>
</html>
