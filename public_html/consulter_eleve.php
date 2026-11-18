<?php
require_once 'connexion.php';

// Affiche les caractéristiques de l'élève sélectionné.
$ideleve = filter_input(INPUT_POST, 'ideleve', FILTER_VALIDATE_INT);

echo "<main class='page'>";
echo "<h1>Fiche élève</h1>";

if (!$ideleve) { // Si 
    echo "<div class='alert alert-error'>Élève invalide.</div>";
} else {
    $stmt = mysqli_prepare(
        $connect,
        "SELECT ideleve, nom, prenom, dateNaiss, dateInscription
         FROM eleves
         WHERE ideleve = ?"
    );
    mysqli_stmt_bind_param($stmt, 'i', $ideleve);
    mysqli_stmt_execute($stmt);
    $eleve = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$eleve) {
        echo "<div class='alert alert-error'>Élève introuvable.</div>";
    } else {
        echo "<div class='card table-wrap'>";
        echo "<table><tbody>";
        echo "<tr><th>Nom</th><td>" . htmlspecialchars($eleve['nom']) . "</td></tr>";
        echo "<tr><th>Prénom</th><td>" . htmlspecialchars($eleve['prenom']) . "</td></tr>";
        echo "<tr><th>Date de naissance</th><td>" . htmlspecialchars($eleve['dateNaiss']) . "</td></tr>";
        echo "<tr><th>Date d'inscription</th><td>" . htmlspecialchars($eleve['dateInscription']) . "</td></tr>";
        echo "</tbody></table>";
        echo "</div>";
    }
}

echo "<div class='actions'>";
echo "<a class='button' href='consultation_eleve.php'>Retour</a>";
echo "</div>";
echo "</main>";

mysqli_close($connect);
?>
