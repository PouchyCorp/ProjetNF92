<?php
include("connexion.php");

date_default_timezone_set('Europe/Paris');
$today = date("Y-m-d");

$requete_seances_passées = "SELECT * FROM seances INNER JOIN themes
          ON seances.idtheme=themes.idtheme
          WHERE seances.DateSeance<'$today'
          ORDER BY seances.DateSeance";
$resultat_seances_passées = mysqli_query($connect, $requete_seances_passées);

echo "<h1>Valider une séance</h1>";
echo "<form method='post' action='valider_seance.php'>";
echo "<select name='choixseancefaite' required>";

while ($seance_passée = mysqli_fetch_array($resultat_seances_passées, MYSQLI_NUM)) {
    echo "<option value='$seance_passée[0]'>$seance_passée[8] - $seance_passée[1]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Valider'>";
echo "</form>";

mysqli_close($connect);
?>
