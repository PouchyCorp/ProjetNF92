<?php
include("connexion.php");

date_default_timezone_set('Europe/Paris');
$today = date("Y-m-d");

$query1 = "SELECT * FROM seances INNER JOIN themes
           ON seances.idtheme=themes.idtheme
           WHERE seances.DateSeance >= '$today' AND themes.supprime=0";
$result1 = mysqli_query($connect, $query1);

$query2 = "SELECT * FROM eleves";
$result2 = mysqli_query($connect, $query2);

echo "<h1>Inscription d'un élève</h1>";
echo "<form method='post' action='inscrire_eleve.php'>";

echo "<label>Séance :</label><br>";
echo "<select name='choixseance' size='5'>";
while ($row1 = mysqli_fetch_array($result1, MYSQLI_NUM)) {
    echo "<option value='$row1[0]'>$row1[8] - $row1[1]</option>";
}
echo "</select><br><br>";

echo "<label>Élève :</label><br>";
echo "<select name='choixeleve' size='5'>";
while ($row2 = mysqli_fetch_array($result2, MYSQLI_NUM)) {
    echo "<option value='$row2[0]'>$row2[1] $row2[2]</option>";
}
echo "</select><br><br>";

echo "<input type='submit' value='Inscrire'>";
echo "</form>";

mysqli_close($connect);
?>
