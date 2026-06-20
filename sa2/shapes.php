<?php
$shapes = array(
    "square" => array(
        "name" => "Square",
        "sides" => 4,
        "formula_area" => "a²",
        "formula_perimeter" => "4a"
    ),
    "rectangle" => array(
        "name" => "Rectangle",
        "sides" => 4,
        "formula_area" => "length × width",
        "formula_perimeter" => "2(length + width)"
    ),
    "circle" => array(
        "name" => "Circle",
        "sides" => 0,
        "formula_area" => "πr²",
        "formula_perimeter" => "2πr (Circumference)"
    ),
    "triangle" => array(
        "name" => "Triangle",
        "sides" => 3,
        "formula_area" => "(base × height) / 2",
        "formula_perimeter" => "a + b + c"
    )
);

function calculateSquareArea($side) {
    return $side * $side;
}

function calculateSquarePerimeter($side) {
    return 4 * $side;
}

function calculateRectangleArea($length, $width) {
    return $length * $width;
}

function calculateRectanglePerimeter($length, $width) {
    return 2 * ($length + $width);
}

function calculateCircleArea($radius) {
    return pi() * $radius * $radius;
}

function calculateCircleCircumference($radius) {
    return 2 * pi() * $radius;
}

function calculateTriangleArea($base, $height) {
    return ($base * $height) / 2;
}

function calculateTrianglePerimeter($a, $b, $c) {
    return $a + $b + $c;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volume of Shapes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="shapes-title">Volume of Shapes</div>
        
        <table class="shapes-table">
            <thead>
                <tr>
                    <th>Values</th>
                    <th>Formula</th>
                    <th>Answer</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>s = 5</td>
                    <td>V = s³</td>
                    <td><?php echo calculateSquareArea(5) * 5; ?></td>
                </tr>
                <tr>
                    <td>l = 8, w = 5, h = 4</td>
                    <td>V = l × w × h</td>
                    <td><?php echo 8 * 5 * 4; ?></td>
                </tr>
                <tr>
                    <td>r = 3</td>
                    <td>V = (4/3)πr³</td>
                    <td><?php echo round((4/3) * pi() * pow(3, 3), 2); ?></td>
                </tr>
                <tr>
                    <td>r = 3, h = 6</td>
                    <td>V = πr²h</td>
                    <td><?php echo round(pi() * pow(3, 2) * 6, 2); ?></td>
                </tr>
                <tr>
                    <td>a = 4, b = 5, h = 6</td>
                    <td>V = (1/3) × base × h</td>
                    <td><?php echo round((1/3) * calculateTriangleArea(4, 5) * 6, 2); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
