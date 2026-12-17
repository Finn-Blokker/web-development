<textarea>
    <?php
$inhoud = file_get_contents("kaarten/img/content.txt");
echo htmlentities($inhoud);
?>
</textarea>
<textarea>
    <?php
    $inhoud = file_get_contents("bestanden_uitlezen.php");
    echo htmlentities($inhoud);
    ?>
</textarea>


