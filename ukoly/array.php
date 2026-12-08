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


echo "<h1>Ukol E</h1>";
$product = [
    "Nazev" => "Jablko",
    "Kategorie" => "Ovoce",
    "Cena" => 10.0,
    "Skladem" => 50
];

echo "<table>";
    foreach($product as $key => $value){
    echo "<tr>";
        echo "<td>$key</td>";
        echo "<td>$value</td";
    echo "</tr>";
    }
echo "</table>";

echo "<h1>Ukol F</h1>";
$coupons = ["LETO20", "STUDENT15", "VIP50"];
$enteredCoupon = "STUDENT15";
if(in_array($enteredCoupon, $coupons)){
    echo "<p>Kupon byl prijat</p>";
} else echo "<p>Kupon nebyl prijat</p>";

echo "<h1>Ukol G</h1>";
    $points = [12, 18, 25, 30];
    echo $points[0] . "<br>"; //musime zadat index
    foreach ($points as $value) { //promena do ktere zapisime hodnotu pola ne musi mit stejnou nazvu jako same pole
    echo "Body: $value<br>";
    }
    echo "Poslední hodnota: " . $points[sizeof($points)-1]; //indexuje od 0 a vypsat posledni hodnotu v poli je lehci pres sizeof() nebo count()