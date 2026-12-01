<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
echo "<h2>A</h2>";
$points[] = 24;
echo count($points) . " | " . $points[0] . " | " . $points[sizeof($points) - 1];

echo "<h2>B</h2>";
echo "<ol>";
    foreach($points as $val){
        echo "<li>$val</li>";
    }
echo "</ol>";

echo "<h2>C</h2>";
$sum = 0;
    foreach($points as $val){
        $sum = $sum + $val;
    }
$prumer = $sum / sizeof($points);
$prumer = round($prumer, 2);
echo "Suma: $sum<br>";
echo "Prumer: $prumer<br>";

echo "<h2>D</h2>";
$splnilo = 0;
$nesplnilo = 0;
foreach($points as $val){
    if($val >= 15) $splnilo++;
    else $nesplnilo++;
}
echo "Test splnilo: $splnilo zaku<br>";
echo "Test nesplnilo: $nesplnilo zaku<br>";

echo "<h2>E</h2>";
$max = $points[0];
$vyborne = 0;
foreach($points as $val){
    if($val > $max) $max = $val;
    if($val >= 25) $vyborne++;
}
echo "Pocet zaku s vysledkem >=25: $vyborne<br>";
echo "Nejvyssi pocet bodu: $max <br>";