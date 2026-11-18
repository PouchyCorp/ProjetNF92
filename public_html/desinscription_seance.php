<?php
require_once 'connexion.php';

// Liste les inscriptions dont la séance n'a pas encore eu lieu.
$today = date('Y-m-d');
$query = "SELECT i.idseance, i.ideleve, e.nom, e.prenom, s.DateSeance, t.nom AS theme
          FROM inscription i
          INNER JOIN eleves e ON i.ideleve = e.ideleve
          INNER JOIN seances s ON i.idseance = s.idseance
          INNER JOIN themes t ON s.idtheme = t.idtheme
          WHERE s.DateSeance >= '$today'
          ORDER BY s.DateSeance, e.nom";
$result = mysqli_query($connect, $query);
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Désinscription</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Désinscrire un élève</h1>";
if (!$result) echo "<div class='alert alert-error'>Erreur : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
elseif (mysqli_num_rows($result) === 0) echo "<div class='alert alert-error'>Aucune inscription à une séance future.</div>";
else {
    echo "<form class='card' method='post' action='desinscrire_seance.php'><div class='field'><label for='inscription'>Inscription</label><select id='inscription' name='inscription' size='8' required>";
    while ($row = mysqli_fetch_assoc($result)) echo "<option value='" . (int)$row['idseance'] . ':' . (int)$row['ideleve'] . "'>" . htmlspecialchars($row['DateSeance'] . ' - ' . $row['theme'] . ' - ' . $row['nom'] . ' ' . $row['prenom']) . "</option>";
    echo "</select></div><div class='actions'><button type='submit'>Désinscrire</button></div></form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
