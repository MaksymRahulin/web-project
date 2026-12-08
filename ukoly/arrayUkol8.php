<?php
echo "<h2>Cast A</h2>";
$items = ["Klavesnice", "Mys", "Monitor", "SLuchatka", "Wekamera"];
echo "<ul>";
    foreach($items as $value){
        echo "<li>$value</li>";
    }
echo "</ul>";

echo "<h2>Cast B</h2>";
    $prices = [890, 450, 4200, 1150, 990];
    $pricesSumm = 0;
    foreach($prices as $value){
        $pricesSumm = $pricesSumm + $value;
    }
$prumernaCena = $pricesSumm / sizeof($prices);
$prumernaCena = round($prumernaCena, 2);
echo "<p>Summa: </p>$pricesSumm ";
echo "<p>Prumerna cena: </p>$prumernaCena";

echo "<h2>Cast C</h2>";
$expensivePrices = 0;
foreach($prices as $value){
    if($value > 1000){
    echo "$value <br>";
    $expensivePrices++;
    }

}
echo "$expensivePrices";

echo "<h2>Cast D</h2>";
$supplier = [
    "Firma" => "BoxTransit",
    "Mesto" => "Plzen",
    "ICO" => 38293859,
    "Doprava zdarma" => "Ano"
];
    foreach($supplier as $key => $value){echo "<table>";

    echo "<tr>";
        echo "<td>$key :</td>";
        echo "<td>$value</td";
    echo "</tr>";
    }
echo "</table>";

echo "<h2>Cast E</h2>";
if(in_array("Monitor", $items)) echo "Polozka byla nalezena.";
else echo "Polozka nebyla nalezena.";