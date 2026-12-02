<?php
include("connexion.php");

$requete_themes_actifs = "SELECT * FROM themes WHERE supprime=0 ORDER BY nom";
$resultat_themes_actifs = mysqli_query($connect, $requete_themes_actifs);

if (!$resultat_themes_actifs) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

echo "<h1>Supprimer un thème</h1>";
echo "<form method='post' action='supprimer_theme.php'>";
echo "<select name='idtheme' size='5'>";

while ($theme_actif = mysqli_fetch_array($resultat_themes_actifs, MYSQLI_NUM)) {
    echo "<option value='$theme_actif[0]'>$theme_actif[1]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Supprimer'>";
echo "</form>";

mysqli_close($connect);
?>
