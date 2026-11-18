<?php
require_once 'connexion.php';

// Nettoie une valeur texte avant de construire la requête.
function cleanText($value, $max) {
    $value = trim((string)$value);
    return mb_substr($value, 0, $max);
}

$nom = isset($_POST['nom']) ? cleanText($_POST['nom'], 30) : '';
$prenom = isset($_POST['prenom']) ? cleanText($_POST['prenom'], 30) : '';
$dateNaiss = isset($_POST['dateNaiss']) ? $_POST['dateNaiss'] : '';

echo "<main class='page'>";
echo "<h1>Récapitulatif</h1>";
echo "<div class='card'>";

if ($nom === '' || $prenom === '' || $dateNaiss === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateNaiss)) {
    echo "<div class='alert alert-error'>Veuillez renseigner tous les champs avec des valeurs valides.</div>";
    echo "<div class='actions'><a class='button secondary' href='ajout_eleve.html'>Corriger</a></div>";
    echo "</div></main>";
    exit;
}

echo "<p><strong>Nom :</strong> " . htmlspecialchars($nom) . "</p>";
echo "<p><strong>Prénom :</strong> " . htmlspecialchars($prenom) . "</p>";
echo "<p><strong>Date de naissance :</strong> " . htmlspecialchars($dateNaiss) . "</p>";

$dateInscription = date('Y-m-d');
$stmt = mysqli_prepare($connect, "SELECT ideleve FROM eleves WHERE nom = ? AND prenom = ?");
mysqli_stmt_bind_param($stmt, 'ss', $nom, $prenom);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$exists = mysqli_num_rows($result) > 0;
mysqli_stmt_close($stmt);

if ($exists) {
    echo "<form method='post' action='valider_eleve.php'>";
    echo "<input type='hidden' name='nom' value='" . htmlspecialchars($nom, ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='prenom' value='" . htmlspecialchars($prenom, ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='dateNaiss' value='" . htmlspecialchars($dateNaiss, ENT_QUOTES) . "'>";
    echo "<div class='alert alert-error'>Un élève porte déjà ce nom et ce prénom. Confirmez-vous cet ajout ?</div>";
    echo "<div class='actions'><button class='secondary' name='confirmation' value='non' type='submit'>Non</button><button name='confirmation' value='oui' type='submit'>Oui, ajouter</button></div>";
    echo "</form>";
} else {
    $query = "INSERT INTO eleves (nom, prenom, dateNaiss, dateInscription) VALUES ('" .
        mysqli_real_escape_string($connect, $nom) . "', '" .
        mysqli_real_escape_string($connect, $prenom) . "', '" .
        mysqli_real_escape_string($connect, $dateNaiss) . "', '$dateInscription')";
    echo "<pre>" . htmlspecialchars($query) . "</pre>";
    $insert = mysqli_query($connect, $query);
    if (!$insert) {
        echo "<div class='alert alert-error'>Insertion impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
    } else {
        echo "<div class='alert alert-success'>Élève ajouté avec succès.</div>";
    }
}
echo "</div></main>";
mysqli_close($connect);
?>
