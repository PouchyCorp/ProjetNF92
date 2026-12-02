<?php
include("connexion.php");

date_default_timezone_set('Europe/Paris');
$today = date("Y-m-d");

// SQL : trouve toutes les séances à venir (date >= aujourd'hui) et dont le thème n'est pas supprimé (supprime=0)
$requete_seances_a_venir = "SELECT * FROM seances INNER JOIN themes
           ON seances.idtheme=themes.idtheme
           WHERE seances.DateSeance >= '$today' AND themes.supprime=0";
$resultat_seances_a_venir = mysqli_query($connect, $requete_seances_a_venir);

$requete_eleves = "SELECT * FROM eleves";
$resultat_eleves = mysqli_query($connect, $requete_eleves);

echo "<h1>Inscription d'un élève</h1>";
echo "<form method='post' action='inscrire_eleve.php'>";

// Sélection de la séance et de l'élève à inscrire avec des listes déroulantes
echo "<label>Séance :</label><br>";
echo "<select name='choixseance' required>";
while ($seance_a_venir = mysqli_fetch_array($resultat_seances_a_venir, MYSQLI_NUM)) {
    echo "<option value='$seance_a_venir[0]'>$seance_a_venir[8] - $seance_a_venir[1]</option>";
}
echo "</select><br><br>";

echo "<label>Élève :</label><br>";
echo "<select name='choixeleve' required>";
while ($eleve = mysqli_fetch_array($resultat_eleves, MYSQLI_NUM)) {
    echo "<option value='$eleve[0]'>$eleve[1] $eleve[2]</option>";
}
echo "</select><br><br>";

echo "<input type='submit' value='Inscrire'>";
echo "</form>";

mysqli_close($connect);
?>
