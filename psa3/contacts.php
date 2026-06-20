<!DOCTYPE html>
<html>
<head>
    <title>Student Directory</title>

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="card">

<?php

$students = array(

array(
    "name"=>"Jeon Jungkook",
    "image"=>"jk.jpg",
    "age"=>28,
    "birthday"=>"September 1, 1997",
    "contact"=>"09123456781"
),

array(
    "name"=>"Kim Taehyung",
    "image"=>"kt.jpg",
    "age"=>30,
    "birthday"=>"December 30, 1995",
    "contact"=>"09123456782"
),

array(
    "name"=>"Park Jimin",
    "image"=>"pj.jpg",
    "age"=>30,
    "birthday"=>"October 13, 1995",
    "contact"=>"09123456783"
),

array(
    "name"=>"Jung Hoseok",
    "image"=>"jh.jpg",
    "age"=>32,
    "birthday"=>"February 18, 1994",
    "contact"=>"09123456784"
),

array(
    "name"=>"Kim Namjoon",
    "image"=>"kn.jpg",
    "age"=>31,
    "birthday"=>"September 12, 1994",
    "contact"=>"09123456785"
),

array(
    "name"=>"Kim Seokjin",
    "image"=>"ks.jpg",
    "age"=>33,
    "birthday"=>"December 4, 1992",
    "contact"=>"09123456786"
),

array(
    "name"=>"Min Yoongi",
    "image"=>"my.jpg",
    "age"=>33,
    "birthday"=>"March 9, 1993",
    "contact"=>"09123456787"
),

array(
    "name"=>"Kim Mingyu",
    "image"=>"km.jpg",
    "age"=>29,
    "birthday"=>"April 6, 1997",
    "contact"=>"09123456788"
),

array(
    "name"=>"Jeon Wonwoo",
    "image"=>"jw.jpg",
    "age"=>29,
    "birthday"=>"July 17, 1996",
    "contact"=>"09123456789"
),

array(
    "name"=>"Choi Soobin",
    "image"=>"cs.jpg",
    "age"=>25,
    "birthday"=>"December 5, 2000.",
    "contact"=>"09123456780"
)

);

usort($students, function($a, $b){
    return strcmp($a['name'], $b['name']);
});

echo "<table>";
echo "<tr><th>no.</th><th>name</th><th>Image</th><th>age</th><th>birthday</th><th>contact number</th></tr>";

$num = 1;
foreach($students as $student){
    echo "<tr>";
    echo "<td>".$num."</td>";
    echo "<td>".$student['name']."</td>";
    echo "<td><img src='".$student['image']."'></td>";
    echo "<td>".$student['age']."</td>";
    echo "<td>".$student['birthday']."</td>";
    echo "<td>".$student['contact']."</td>";
    echo "</tr>";
    $num++;
}

echo "</table>";

?>

</div>

</div>

</body>
</html>