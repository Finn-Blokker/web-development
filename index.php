<?php

#If, then & else
echo "opdracht 1";
echo "<br>\n";
$getal = 1;
if ($getal > 0){
    echo "het getal is groter dan 0";
}
echo "<br>\n";
echo "<br>\n";

echo "opdracht 2";
echo "<br>\n";
$getal2 = 5;
if ($getal2 > 0 and $getal2 < 10){
    echo "het getal ligt tussen de 0 en de 10";
}
echo "<br>\n";
echo "<br>\n";

echo "opdracht 3";
echo "<br>\n";
$getal3 = 3;
if ($getal2 > 0 and $getal2 < 10){
    if ($getal3 > 5.5) {
        echo "dit is een voldoende";
        }
    else{
        echo "dit is een onvoldoende";
    }
}
