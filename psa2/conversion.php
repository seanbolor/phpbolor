<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Length Conversion Table</h2>

    <?php

    // METRIC CONVERSIONS - Formulas: cm*10=mm, dm*10=cm, m*100=cm, km*1000=m
    echo "<table>";
    echo "<tr><th colspan='6'>METRIC CONVERSIONS</th></tr>";
    echo "<tr><td>1 centimeter</td><td>=</td><td>10 millimeters</td><td>1 cm</td><td>=</td><td>10 mm</td></tr>";
    echo "<tr><td>1 decimeter</td><td>=</td><td>10 centimeters</td><td>1 dm</td><td>=</td><td>10 cm</td></tr>";
    echo "<tr><td>1 meter</td><td>=</td><td>100 centimeters</td><td>1 m</td><td>=</td><td>100 cm</td></tr>";
    echo "<tr><td>1 kilometer</td><td>=</td><td>1000 meters</td><td>1 km</td><td>=</td><td>1000 m</td></tr>";
    echo "</table>";

    // IMPERIAL CONVERSIONS - Formulas: ft*12=in, yd*3=ft, ch*22=yd, fur*220=yd, mi*1760=yd
    echo "<table>";
    echo "<tr><th colspan='6'>IMPERIAL CONVERSIONS</th></tr>";
    echo "<tr><td>1 foot</td><td>=</td><td>12 inches</td><td>1 ft</td><td>=</td><td>12 in</td></tr>";
    echo "<tr><td>1 yard</td><td>=</td><td>3 feet</td><td>1 yd</td><td>=</td><td>3 ft</td></tr>";
    echo "<tr><td>1 chain</td><td>=</td><td>22 yards</td><td>1 ch</td><td>=</td><td>22 yd</td></tr>";
    echo "<tr><td>1 furlong</td><td>=</td><td>220 yards (or 10 chains)</td><td>1 fur</td><td>=</td><td>220 yd (or 10ch)</td></tr>";
    echo "<tr><td>1 mile</td><td>=</td><td>1760 yards (or 8 furlongs)</td><td>1 mi</td><td>=</td><td>1760 yd (or 8fur)</td></tr>";
    echo "</table>";

    // METRIC TO IMPERIAL CONVERSIONS - Formulas: mm*0.03937=in, cm*0.39370=in, m*39.37008=in, m*3.28084=ft, m*1.09361=yd, km*1093.6133=yd, km*0.62137=mi
    echo "<table>";
    echo "<tr><th colspan='6'>METRIC TO IMPERIAL CONVERSIONS</th></tr>";
    echo "<tr><td>1 millimeter</td><td>=</td><td>0.03937 inches</td><td>1 mm</td><td>=</td><td>0.03937 in</td></tr>";
    echo "<tr><td>1 centimeter</td><td>=</td><td>0.39370 inches</td><td>1 cm</td><td>=</td><td>0.39370 in</td></tr>";
    echo "<tr><td>1 meter</td><td>=</td><td>39.37008 inches</td><td>1 m</td><td>=</td><td>39.37008 in</td></tr>";
    echo "<tr><td>1 meter</td><td>=</td><td>3.28084 feet</td><td>1 m</td><td>=</td><td>3.28084 ft</td></tr>";
    echo "<tr><td>1 meter</td><td>=</td><td>1.09361 yards</td><td>1 m</td><td>=</td><td>1.09361 yd</td></tr>";
    echo "<tr><td>1 kilometer</td><td>=</td><td>1093.6133 yards</td><td>1 km</td><td>=</td><td>1093.6133 yd</td></tr>";
    echo "<tr><td>1 kilometer</td><td>=</td><td>0.62137 miles</td><td>1 km</td><td>=</td><td>0.62137 mi</td></tr>";
    echo "</table>";

    // IMPERIAL TO METRIC CONVERSIONS - Formulas: in*2.54=cm, ft*30.48=cm, yd*91.44=cm, yd*0.9144=m, mi*1609.344=m, mi*1.609344=km
    echo "<table>";
    echo "<tr><th colspan='6'>IMPERIAL TO METRIC CONVERSIONS</th></tr>";
    echo "<tr><td>1 inch</td><td>=</td><td>2.54 centimeters</td><td>1 in</td><td>=</td><td>2.54 cm</td></tr>";
    echo "<tr><td>1 foot</td><td>=</td><td>30.48 centimeters</td><td>1 ft</td><td>=</td><td>30.48 cm</td></tr>";
    echo "<tr><td>1 yard</td><td>=</td><td>91.44 centimeters</td><td>1 yd</td><td>=</td><td>91.44 cm</td></tr>";
    echo "<tr><td>1 yard</td><td>=</td><td>0.9144 meters</td><td>1 yd</td><td>=</td><td>0.9144 m</td></tr>";
    echo "<tr><td>1 mile</td><td>=</td><td>1609.344 meters</td><td>1 mi</td><td>=</td><td>1609.344 m</td></tr>";
    echo "<tr><td>1 mile</td><td>=</td><td>1.609344 kilometers</td><td>1 mi</td><td>=</td><td>1.609344 km</td></tr>";
    echo "</table>";

    ?>
    
</body>
</html>