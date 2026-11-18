<?php
require_once 'connexion.php';

// Une seule requête UPDATE est effectuée pour chaque élève.
$idseance = filter_input(INPUT_POST, 'idseance', FILTER_VALIDATE_INT);
$notes = $_POST['note'] ?? [];
echo "<main class='page'><h1>Enregistrement des notes</h1><div class='card'>";
if (!$idseance || !is_array($notes) || count($notes) === 0) {
    echo "<div class='alert alert-error'>Aucune note valide à enregistrer.</div>";
} else {
    $count = 0;
    $errors = 0;
    foreach ($notes as $ideleve => $note) {
        $ideleve = filter_var($ideleve, FILTER_VALIDATE_INT);
        $note = filter_var($note, FILTER_VALIDATE_INT);
        if ($ideleve === false || $note === false || $note < 0 || $note > 40) {
            $errors++;
            continue;
        }
        $query = "UPDATE inscription SET note = " . (int)$note . " WHERE idseance = " . (int)$idseance . " AND ideleve = " . (int)$ideleve;
        if (mysqli_query($connect, $query) && mysqli_affected_rows($connect) >= 0) {
            $count++;
        } else {
            $errors++;
        }
    }
    if ($errors === 0) {
        echo "<div class='alert alert-success'>$count note(s) enregistrée(s).</div>";
    } else {
        echo "<div class='alert alert-error'>Certaines notes sont invalides ou n'ont pas pu être mises à jour ($errors erreur(s)).</div>";
    }
}
echo "<div class='actions'><a class='button' href='validation_seance.php'>Revenir aux séances</a></div></div></main>";
mysqli_close($connect);
?>
