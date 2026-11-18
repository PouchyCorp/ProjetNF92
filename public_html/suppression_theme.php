<?php
require_once 'connexion.php';

// La suppression sera logique : les anciennes séances restent disponibles.
$query = "SELECT idtheme, nom, descriptif FROM themes WHERE supprime = 0 ORDER BY nom";
$result = mysqli_query($connect, $query);
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Suppression d'un thème</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Supprimer un thème</h1>";
if (!$result) {
    echo "<div class='alert alert-error'>Erreur : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
} elseif (mysqli_num_rows($result) === 0) {
    echo "<div class='alert alert-error'>Aucun thème actif.</div>";
} else {
    echo "<form class='card' method='post' action='supprimer_theme.php'><div class='field'><label for='idtheme'>Thème actif</label><select id='idtheme' name='idtheme' required>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='" . (int)$row['idtheme'] . "'>" . htmlspecialchars($row['nom']) . "</option>";
    }
    echo "</select></div><div class='actions'><button type='submit'>Supprimer</button></div></form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
