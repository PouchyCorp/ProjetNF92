<?php
include("connexion.php");

$ideleve = $_POST['ideleve'];
date_default_timezone_set('Europe/Paris');
$today = date("Y-m-d");

$query = "SELECT * FROM inscription
          INNER JOIN seances ON inscription.idseance=seances.idseance
          INNER JOIN themes ON seances.idtheme=themes.idtheme
          WHERE inscription.ideleve='$ideleve'
          AND seances.DateSeance>='$today'";
$result = mysqli_query($connect, $query);

echo "<h1>Séances à venir</h1>";
echo "<table border='1'>";
echo "<tr><th>Date</th><th>Thème</th></tr>";

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    echo "<tr><td>$row[4]</td><td>$row[8]</td></tr>";
}

echo "</table>";
mysqli_close($connect);
?>
