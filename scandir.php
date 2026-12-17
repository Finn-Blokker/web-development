<pre>
<?php
$alles = scandir("kaarten/img/back");
$alles = array_splice($alles, 2);
foreach ($alles as $a) {
    $a_clean = str_replace(".png","",$a);
    echo "<a href=\"http://localhost/phpopdrachten/scandir.php?kaart=$a\" >$a_clean</a>";
    echo "<br>";
}
    if (isset($_GET['kaart'])) {
        $kaart = $_GET['kaart'];
        echo "<img alt='$kaart' height='500' src='kaarten/img/back/$kaart'>";
    }
?>
</pre>