<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="multiplication-container">
        <div class="multiplication-table">
            <h1>Multiplication Table</h1>
            
            <?php
            echo "<table>";
            
            for ($i = 0; $i <= 10; $i++) {
                echo "<tr>";
                for ($j = 0; $j <= 10; $j++) {
                    $result = $i * $j;
                    
                    $color = (($i + $j) % 2 == 0) ? "even" : "odd";
                    
                    echo "<td class='" . $color . "'>" . $result . "</td>";
                }
                echo "</tr>";
            }
            
            echo "</table>";
            ?>
        </div>
    </div>
</body>
</html>
