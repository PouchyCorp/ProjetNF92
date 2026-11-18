<?php
require_once 'connexion.php';

// Page de sélection avant affichage du calendrier.
$result = mysqli_query($connect, "SELECT ideleve, nom, prenom, dateNaiss FROM eleves ORDER BY nom, prenom");
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Calendrier élève</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Calendrier d'un élève</h1>";
if (!$result || mysqli_num_rows($result) === 0) echo "<div class='alert alert-error'>Aucun élève disponible.</div>";
else {
    echo "<form class='card' method='post' action='visualiser_calendrier_eleve.php'><div class='field'><label for='ideleve'>Élève</label><select id='ideleve' name='ideleve' size='6' required>";
    while ($row = mysqli_fetch_assoc($result)) echo "<option value='" . (int)$row['ideleve'] . "'>" . htmlspecialchars($row['nom'] . ' ' . $row['prenom']) . "</option>";
    echo "</select></div><div class='actions'><button type='submit'>Afficher le calendrier</button></div></form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
