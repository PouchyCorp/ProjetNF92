<?php
include("connexion.php");

$query = "SELECT * FROM themes WHERE supprime=0";
$result = mysqli_query($connect, $query);

echo "<h1>Création d'une nouvelle séance</h1>";

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

echo "<form method='post' action='ajouter_seance.php'>";
echo "<label>Thème :</label><br>";
echo "<select name='menuChoixTheme' size='4'>";

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    echo "<option value='$row[0]'>$row[1]</option>";
}

echo "</select><br><br>";
echo "<label>Date :</label><br>";
echo "<input type='date' name='datese'><br><br>";
echo "<label>Effectif maximum :</label><br>";
echo "<input type='number' name='effmax' min='1'><br><br>";
echo "<input type='submit' value='Enregistrer séance'>";
echo "</form>";

mysqli_close($connect);
?>
