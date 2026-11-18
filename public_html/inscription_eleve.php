<?php
require_once 'connexion.php';

// Affiche seulement les séances futures ayant encore des places.
$today = date('Y-m-d');
$seanceQuery = "SELECT s.idseance, s.DateSeance, s.EffMax, t.nom,
                (SELECT COUNT(*) FROM inscription i WHERE i.idseance = s.idseance) AS places
                FROM seances s INNER JOIN themes t ON s.idtheme = t.idtheme
                WHERE s.DateSeance >= '$today' AND t.supprime = 0
                ORDER BY s.DateSeance, t.nom";
$seances = mysqli_query($connect, $seanceQuery);
$eleves = mysqli_query($connect, "SELECT ideleve, nom, prenom, dateNaiss FROM eleves ORDER BY nom, prenom");
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Inscription</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'><h1>Inscrire un élève</h1>";
if (!$seances || !$eleves) {
    echo "<div class='alert alert-error'>Impossible de charger les données : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
} elseif (mysqli_num_rows($seances) === 0) {
    echo "<div class='alert alert-error'>Aucune séance disponible dans le futur.</div>";
} elseif (mysqli_num_rows($eleves) === 0) {
    echo "<div class='alert alert-error'>Aucun élève enregistré.</div>";
} else {
    echo "<form class='card' method='post' action='inscrire_eleve.php'><div class='form-grid'><div class='field'><label for='choixeleve'>Élève</label><select id='choixeleve' name='choixeleve' size='6' required>";
    while ($eleve = mysqli_fetch_assoc($eleves)) {
        echo "<option value='" . (int)$eleve['ideleve'] . "'>" . htmlspecialchars($eleve['nom'] . ' ' . $eleve['prenom'] . ' - né(e) le ' . $eleve['dateNaiss']) . "</option>";
    }
    echo "</select></div><div class='field'><label for='choixseance'>Séance</label><select id='choixseance' name='choixseance' size='6' required>";
    $available = false;
    while ($seance = mysqli_fetch_assoc($seances)) {
        $complet = (int)$seance['places'] >= (int)$seance['EffMax'];
        if (!$complet) $available = true;
        echo "<option value='" . (int)$seance['idseance'] . "'" . ($complet ? ' disabled' : '') . ">" . htmlspecialchars($seance['nom'] . ' - ' . $seance['DateSeance'] . ' (' . $seance['places'] . '/' . $seance['EffMax'] . ')') . "</option>";
    }
    echo "</select></div></div>";
    echo $available ? "<div class='actions'><button type='submit'>Valider l'inscription</button></div>" : "<div class='alert alert-error'>Toutes les séances disponibles sont complètes.</div>";
    echo "</form>";
}
echo "</main></body></html>";
mysqli_close($connect);
?>
