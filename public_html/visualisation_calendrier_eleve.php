<?php
include("connexion.php");

$requete_eleves = "SELECT * FROM eleves ORDER BY nom";
$resultat_eleves = mysqli_query($connect, $requete_eleves);

echo "<h1>Calendrier d'un élève</h1>";
echo "<form method='post' action='visualiser_calendrier_eleve.php'>";
echo "<select name='ideleve' required>";

while ($eleve = mysqli_fetch_array($resultat_eleves, MYSQLI_NUM)) {
    echo "<option value='$eleve[0]'>$eleve[1] $eleve[2]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Afficher'>";
echo "</form>";

mysqli_close($connect);
?>
