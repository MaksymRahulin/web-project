<?php
echo "<h1>Ukol 1</h1>";
$movies = ["Spider Man", "Batman", "Marvel", "Iron Man"];
echo $movies[0] . " | " . $movies[3];
$movies[] = "Avatar";
echo " | " . count($movies);

echo "<h1>Ukol 2</h1>";
echo "<ol>";
    foreach($movies as $hodnota){
        echo "<li>$hodnota</li>";
    }
echo "</ol>";

echo "<h1>Ukol 3</h1>";
$grades = [1, 2, 1, 3, 2, 1, 4];
$sum = 0;
foreach($grades as $hodnota){
    $sum = $sum + $hodnota;
}
$prumer = $sum / sizeof($grades);
$prumer = round($prumer, 2);
echo "Summa znamek: $sum<br>";
echo "Prumer: $prumer";

echo "<h1>Ukol 4</h1>";
$temperatures = [18, 22, 25, 19, 27, 24, 16];
$countHotDay = 0;
foreach($temperatures as $val){
    if($val >= 23){
    echo "$val °C<br>";
    $countHotDay++;
    }
}
echo "Dny s >23°C: $countHotDay";