<?php
include("connexion.php");

$requete_themes = "SELECT * FROM themes WHERE supprime=0";
$resultat_themes = mysqli_query($connect, $requete_themes);

echo "<h1>Création d'une nouvelle séance</h1>";

if (!$resultat_themes) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

echo "<form method='post' action='ajouter_seance.php'>";
echo "<label>Thème :</label><br>";
echo "<select name='menuChoixTheme' size='4'>";

while ($theme = mysqli_fetch_array($resultat_themes, MYSQLI_NUM)) {
    echo "<option value='$theme[0]'>$theme[1]</option>";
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
