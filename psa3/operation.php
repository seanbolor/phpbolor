<!DOCTYPE html>
<html>
<head>
    <title>Array Operations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>PHP Array Operations</h1>

    <?php

    $numbers = array(20, 22, 87, 41, 4, 6, 7, 9, 12, 15);

    $sum = 0;
    $difference = $numbers[0];
    $product = 1;
    $quotient = $numbers[0];

    foreach($numbers as $num){
        $sum += $num;
        $product *= $num;
    }
    for($i = 1; $i < count($numbers); $i++){
        $difference -= $numbers[$i];
        $quotient /= $numbers[$i];
    }

    ?>

    <div class="card">

        <?php
        
        $numbers_list = "";
        foreach($numbers as $num){
            $numbers_list .= $num . ", ";
        }
        $numbers_list = rtrim($numbers_list, ", ");
        
        echo "<table>";
        echo "<tr><td colspan='2'>Array list: " . $numbers_list . "</td></tr>";
        echo "<tr><td>Addition</td><td>" . $sum . "</td></tr>";
        echo "<tr><td>Subtraction</td><td>" . $difference . "</td></tr>";
        echo "<tr><td>Multiplication</td><td>" . $product . "</td></tr>";
        echo "<tr><td>Division</td><td>" . $quotient . "</td></tr>";
        echo "</table>";
        
        ?>

    </div>

</div>

</body>
</html>