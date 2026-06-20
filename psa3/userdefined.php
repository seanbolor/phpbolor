<!DOCTYPE html>
<html>
<head>
    <title>User Defined Function</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>User Defined Function</h1>

    <div class="card">

        <?php

        function computeValues($a, $b, $c){

            $sum = $a + $b + $c;
            $difference = $a - $b - $c;
            $product = $a * $b * $c;
            $quotient = $a / $b / $c;

            echo "<table>";
            echo "<tr><td colspan='2'>My Parameter values: $a, $b, $c</td></tr>";
            echo "<tr><td>Addition</td><td>$sum</td></tr>";
            echo "<tr><td>Subtraction</td><td>$difference</td></tr>";
            echo "<tr><td>Multiplication</td><td>$product</td></tr>";
            echo "<tr><td>Division</td><td>$quotient</td></tr>";
            echo "</table>";
        }

        computeValues(10, 26, 2);

        ?>

    </div>

</div>

</body>
</html>