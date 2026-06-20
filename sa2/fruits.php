<?php

$fruits = array(
    array(
        "name" => "Banana",
        "color" => "Yellow",
        "image" => "banana.png",
        "facts" => "Bananas are a healthful addition to a balanced diet, as they provide a range of vital nutrients and are a good source of fiber."
    ),
    array(
        "name" => "Apple",
        "color" => "Red",
        "image" => "apple.png",
        "facts" => "Apples are nutritious fruits rich in dietary fiber and vitamin C. They help maintain good health and support digestive function."
    ),
    array(
        "name" => "Orange",
        "color" => "Orange",
        "image" => "orange.png",
        "facts" => "Oranges are excellent sources of vitamin C and other nutrients. They boost immunity and promote overall health and wellness."
    ),
    array(
        "name" => "Mango",
        "color" => "Golden Yellow",
        "image" => "mango.png",
        "facts" => "Mangoes are rich in antioxidants and vitamins. Known as the king of fruits, they provide numerous health benefits."
    ),
    array(
        "name" => "Strawberry",
        "color" => "Red",
        "image" => "strawberry.png",
        "facts" => "Strawberries are packed with vitamin C and antioxidants. They support heart health and provide excellent nutritional value."
    ),
    array(
        "name" => "Blueberry",
        "color" => "Purple Blue",
        "image" => "blueberry.png",
        "facts" => "Blueberries are superfruits loaded with antioxidants. They improve brain function and support long-term health."
    ),
    array(
        "name" => "Grape",
        "color" => "Purple",
        "image" => "grape.png",
        "facts" => "Grapes contain powerful antioxidants and are good for heart health. They can be eaten fresh or used in wine production."
    ),
    array(
        "name" => "Pineapple",
        "color" => "Yellow Brown",
        "image" => "pineapple.png",
        "facts" => "Pineapples are tropical fruits rich in vitamin C and bromelain, which aid digestion and boost immunity."
    ),
    array(
        "name" => "Watermelon",
        "color" => "Green Red",
        "image" => "watermelon.png",
        "facts" => "Watermelons are hydrating fruits with high water content. They are refreshing and packed with antioxidants like lycopene."
    ),
    array(
        "name" => "Papaya",
        "color" => "Orange",
        "image" => "papaya.png",
        "facts" => "Papayas are tropical fruits rich in vitamin A, vitamin C, and digestive enzymes that promote gut health."
    )
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fruits</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="fruits-title">My Fruits</div>
        
        <table class="fruits-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Facts</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($fruits as $fruit) {
                    echo "<tr>";
                    echo "<td><img src='" . $fruit['image'] . "' alt='" . $fruit['name'] . "' class='fruit-image'></td>";
                    echo "<td><div class='fruit-name'>" . $fruit['name'] . "</div></td>";
                    echo "<td><div class='fruit-description'><span class='description-label'>Color:</span><br>" . $fruit['color'] . "</div></td>";
                    echo "<td><div class='fruit-facts'>" . $fruit['facts'] . "</div></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
