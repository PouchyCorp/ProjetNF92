<?php
include("connexion.php");

date_default_timezone_set('Europe/Paris');
$today = date("Y-m-d");

$query = "SELECT * FROM seances INNER JOIN themes
          ON seances.idtheme=themes.idtheme
          WHERE seances.DateSeance<'$today'
          ORDER BY seances.DateSeance";
$result = mysqli_query($connect, $query);

echo "<h1>Valider une séance</h1>";
echo "<form method='post' action='valider_seance.php'>";
echo "<select name='choixseancefaite' size='5'>";

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    echo "<option value='$row[0]'>$row[8] - $row[1]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Valider'>";
echo "</form>";

mysqli_close($connect);
?>
