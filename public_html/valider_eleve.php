<?php
require_once 'connexion.php';

// Cette page reçoit la confirmation après la détection d'un doublon.
$nom = trim((string)($_POST['nom'] ?? ''));
$prenom = trim((string)($_POST['prenom'] ?? ''));
$dateNaiss = trim((string)($_POST['dateNaiss'] ?? ''));
$confirmation = $_POST['confirmation'] ?? '';

echo "<main class='page'><h1>Confirmation élève</h1><div class='card'>";
if ($confirmation !== 'oui') {
    echo "<div class='alert alert-error'>L'enregistrement a été abandonné.</div>";
} elseif ($nom === '' || $prenom === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateNaiss)) {
    echo "<div class='alert alert-error'>Informations invalides.</div>";
} else {
    $dateInscription = date('Y-m-d');
    $query = "INSERT INTO eleves (nom, prenom, dateNaiss, dateInscription) VALUES ('" .
        mysqli_real_escape_string($connect, $nom) . "', '" .
        mysqli_real_escape_string($connect, $prenom) . "', '" .
        mysqli_real_escape_string($connect, $dateNaiss) . "', '$dateInscription')";
    echo "<pre>" . htmlspecialchars($query) . "</pre>";
    if (mysqli_query($connect, $query)) {
        echo "<div class='alert alert-success'>Élève ajouté avec succès.</div>";
    } else {
        echo "<div class='alert alert-error'>Insertion impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
    }
}
echo "<div class='actions'><a class='button' href='ajout_eleve.html'>Nouvel élève</a></div></div></main>";
mysqli_close($connect);
?>
