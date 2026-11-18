<?php
require_once 'connexion.php';

// Page de sélection de l'élève à consulter.
$result = mysqli_query($connect, "SELECT ideleve, nom, prenom, dateNaiss, dateInscription FROM eleves ORDER BY nom, prenom");
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Consulter un élève</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Consulter un élève</h1>";
if (!$result) echo "<div class='alert alert-error'>Erreur : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
elseif (mysqli_num_rows($result) === 0) echo "<div class='alert alert-error'>Aucun élève enregistré.</div>";
else {
    echo "<form class='card' method='post' action='consulter_eleve.php'><div class='field'><label for='ideleve'>Élève</label><select id='ideleve' name='ideleve' size='6' required>";
    while ($row = mysqli_fetch_assoc($result)) echo "<option value='" . (int)$row['ideleve'] . "'>" . htmlspecialchars($row['nom'] . ' ' . $row['prenom'] . ' - né(e) le ' . $row['dateNaiss']) . "</option>";
    echo "</select></div><div class='actions'><button type='submit'>Afficher</button></div></form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
