
<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];

$points[] = 24;

echo "<h2>Část A – Základní údaje</h2>";

echo "Počet žáků: " . count($points) . "<br>";
echo "První výsledek: " . $points[0] . " bodů<br>";
echo "Poslední výsledek: " . $points[count($points) - 1] . " bodů<br>";

echo "<h2>Část B – Seznam výsledků</h2>";

echo "<ol>";

foreach ($points as $point) {
    echo "<li>" . $point . " bodů</li>";
}

echo "</ol>";

echo "<h2>Část C – Součet a průměr</h2>";

$sum = 0;

foreach ($points as $point) {
    $sum += $point;
}

$average = round($sum / count($points), 2);

echo "Celkový součet bodů: " . $sum . "<br>";
echo "Aritmetický průměr: " . $average . " bodů<br>";
php?>
