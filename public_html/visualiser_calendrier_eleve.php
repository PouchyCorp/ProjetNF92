<?php
include("connexion.php");

$ideleve = $_POST['ideleve'];
date_default_timezone_set('Europe/Paris');
$today = date("Y-m-d");

$requete_seances_eleve = "SELECT * FROM inscription
          INNER JOIN seances ON inscription.idseance=seances.idseance
          INNER JOIN themes ON seances.idtheme=themes.idtheme
          WHERE inscription.ideleve='$ideleve'
          AND seances.DateSeance>='$today'";
$resultat_seances_eleve = mysqli_query($connect, $requete_seances_eleve);

echo "<h1>Séances à venir</h1>";
echo "<table border='1'>";
echo "<tr><th>Date</th><th>Thème</th></tr>";

while ($seance_eleve = mysqli_fetch_array($resultat_seances_eleve, MYSQLI_NUM)) {
    echo "<tr><td>$seance_eleve[4]</td><td>$seance_eleve[8]</td></tr>";
}

echo "</table>";
mysqli_close($connect);
?>
