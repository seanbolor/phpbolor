<?php require 'header.php'; ?>
<div class="story-container">
  <div class="story-box">
    <h2>PHP String Functions Exercise</h2>
    <?php
    $names = array("jungkook","taehyung","yoongi","jimin","seokjin","namjoon","hoseok","soobin","beomgyu","yeonjun",
                   "heuning","mingyu","wonwoo","adrian","aleson","czarli","jorge","chris","aiden","alek");

    echo "<table>
    <tr>
    <th>Name</th>
    <th>Length</th>
    <th>Uppercase First</th>
    <th>Replace Vowels</th>
    <th>Position of 'a'</th>
    <th>Reverse</th>
    </tr>";

    foreach($names as $name){
      echo "<tr>";
      echo "<td>$name</td>";
      echo "<td>".strlen($name)."</td>";
      echo "<td>".ucfirst($name)."</td>";
      echo "<td>".str_replace(array('a','e','i','o','u'), '@', $name)."</td>";
      echo "<td>".strpos($name,'a')."</td>";
      echo "<td>".strrev($name)."</td>";
      echo "</tr>";
    }
    echo "</table>";
    ?>
  </div>
</div>
