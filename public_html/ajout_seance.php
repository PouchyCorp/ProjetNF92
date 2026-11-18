<?php
require_once 'connexion.php';

// Le formulaire ne propose que les thèmes dont supprime vaut zéro.
$today = date('Y-m-d');
$query = "SELECT idtheme, nom, descriptif FROM themes WHERE supprime = 0 ORDER BY nom";
$result = mysqli_query($connect, $query);
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Nouvelle séance</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Nouvelle séance</h1>";
if (!$result) {
    echo "<div class='alert alert-error'>Impossible de charger les thèmes : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
} elseif (mysqli_num_rows($result) === 0) {
    echo "<div class='alert alert-error'>Aucun thème actif. Ajoutez ou réactivez un thème.</div>";
} else {
    echo "<form class='card' method='post' action='ajouter_seance.php'><div class='form-grid'><div class='field'><label for='menuChoixTheme'>Thème actif</label><select id='menuChoixTheme' name='menuChoixTheme' size='5' required>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='" . (int)$row['idtheme'] . "'>" . htmlspecialchars($row['nom']) . " - " . htmlspecialchars($row['descriptif']) . "</option>";
    }
    echo "</select></div><div class='field'><label for='DateSeance'>Date de la séance</label><input id='DateSeance' name='DateSeance' type='date' min='$today' required></div><div class='field field-full'><label for='EffMax'>Nombre maximal d'inscriptions</label><input id='EffMax' name='EffMax' type='number' min='1' max='200' required></div></div><div class='actions'><button type='submit'>Enregistrer la séance</button></div></form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
