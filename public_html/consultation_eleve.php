<?php
include("connexion.php");

$query = "SELECT * FROM eleves ORDER BY nom";
$result = mysqli_query($connect, $query);

echo "<h1>Consulter un élève</h1>";
echo "<form method='post' action='consulter_eleve.php'>";
echo "<select name='ideleve' size='5'>";

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    echo "<option value='$row[0]'>$row[1] $row[2]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Consulter'>";
echo "</form>";

mysqli_close($connect);
?>
