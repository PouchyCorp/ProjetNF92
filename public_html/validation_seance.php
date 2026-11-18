<?php
require_once 'connexion.php';

// Une séance ne peut être validée que si elle est déjà passée.
$today = date('Y-m-d');
$query = "SELECT s.idseance, s.DateSeance, t.nom
          FROM seances s INNER JOIN themes t ON s.idtheme = t.idtheme
          WHERE s.DateSeance < '$today'
          ORDER BY s.DateSeance DESC, t.nom";
$result = mysqli_query($connect, $query);
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Validation séance</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Valider une séance</h1>";
if (!$result) {
    echo "<div class='alert alert-error'>Erreur : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
} elseif (mysqli_num_rows($result) === 0) {
    echo "<div class='alert alert-error'>Aucune séance passée.</div>";
} else {
    echo "<form class='card' method='post' action='valider_seance.php'><div class='field'><label for='choixseancefaite'>Séance passée</label><select id='choixseancefaite' name='choixseancefaite' size='6' required>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='" . (int)$row['idseance'] . "'>" . htmlspecialchars($row['nom'] . ' - ' . $row['DateSeance']) . "</option>";
    }
    echo "</select></div><div class='actions'><button type='submit'>Saisir les notes</button></div></form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
