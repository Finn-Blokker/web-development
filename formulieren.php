<?php
echo "opdracht 7";
echo "<br>\n";
?>
    <form method="get" action="formulieren.php">
        colorcode: <input type="text" name="colorcode" title="colorcode"><br>
        <input type="submit" value="Verzenden">
    </form>

    <style>
        body {background-color: <?php
if (isset($_GET['colorcode'])) {
    echo $_GET['colorcode'];
}
?>}
    </style>
<?php
echo "<br>\n";
echo "opdracht 8";
echo "<br>\n";
?>
    <form method="get" action="formulieren.php">
        naam: <input type="text" name="naam" title="naam"><br>
        leeftijd: <input type="number" name="leeftijd" title="leeftijd"><br>
        <input type="submit" value="Verzenden">
    </form>
<?php
if (isset($_GET['leeftijd'])){
    for ($i = 0; $i < $_GET['leeftijd']; $i++){
        echo $_GET['naam'];
        echo "<br>\n";
    }
}
echo "opdracht 9";
echo "<br>\n";
?>
    <form method="get" action="formulieren.php">
        nummer: <input type="number" name="nummer" title="nummer"><br>
        <input type="submit" value="Verzenden">
    </form>
<?php
if (isset($_GET['nummer'])){
    $getal = $_GET['nummer'];
    for ($i = 1; $i <= 10; $i++){
        echo ($i), " x ", $getal, " = ", ($i * $getal);
        echo "<br>\n";
    }

}
echo "<br>\n";
echo "<br>\n";
