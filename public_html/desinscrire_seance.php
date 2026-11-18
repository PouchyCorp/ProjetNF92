<?php
require_once 'connexion.php';

// Vérifie encore la date avant de supprimer l'inscription.
$inscription = trim((string)($_POST['inscription'] ?? ''));
echo "<main class='page'><h1>Désinscription</h1><div class='card'>";
if (!preg_match('/^(\d+):(\d+)$/', $inscription, $ids)) echo "<div class='alert alert-error'>Sélection invalide.</div>";
else {
    $idseance = (int)$ids[1];
    $ideleve = (int)$ids[2];
    $stmt = mysqli_prepare($connect, "SELECT DateSeance FROM seances WHERE idseance = ?");
    mysqli_stmt_bind_param($stmt, 'i', $idseance);
    mysqli_stmt_execute($stmt);
    $seance = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$seance) echo "<div class='alert alert-error'>Séance introuvable.</div>";
    elseif ($seance['DateSeance'] < date('Y-m-d')) echo "<div class='alert alert-error'>Impossible de désinscrire un élève d'une séance déjà passée.</div>";
    else {
        $query = "DELETE FROM inscription WHERE idseance = " . $idseance . " AND ideleve = " . $ideleve;
        echo "<pre>" . htmlspecialchars($query) . "</pre>";
        if (mysqli_query($connect, $query)) echo "<div class='alert alert-success'>Élève désinscrit.</div>";
        else echo "<div class='alert alert-error'>Désinscription impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
    }
}
echo "</div></main>";
mysqli_close($connect);
?>
