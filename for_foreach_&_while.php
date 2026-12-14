<?php
echo "opdracht 4";
echo "<br>\n";
for ($i = 2; $i <= 10;) {
    echo $i . "<br>";
    $i += 2;
}
echo "<br>\n";
echo "<br>\n";

echo "opdracht 5";
echo "<br>\n";
$getal = 7;
for ($i = 1; $i <= 10; $i++){
    echo ($i), " x ", $getal, " = ", ($i * $getal);
    echo "<br>\n";
}
echo "<br>\n";
echo "<br>\n";

echo "opdracht 6";
echo " <br>\n";
$getal1 = 1;
$getal2 = 1;
echo 1;
echo "<br>\n";
for ($i = 1; $getal1 + $getal2 <= 1000;){
    $i = $getal1+ $getal2;
    echo $i;
    echo "<br>\n";
    $getal1 = $getal2;
    $getal2 = $i;
}