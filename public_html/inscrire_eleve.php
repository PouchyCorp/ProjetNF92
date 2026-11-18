<?php
require_once 'connexion.php';

// Contrôle la capacité, la date et le doublon avant l'inscription.
$idseance = filter_input(INPUT_POST, 'choixseance', FILTER_VALIDATE_INT);
$ideleve = filter_input(INPUT_POST, 'choixeleve', FILTER_VALIDATE_INT);
echo "<main class='page'><h1>Inscription</h1><div class='card'>";
if (!$idseance || !$ideleve) {
    echo "<div class='alert alert-error'>Veuillez sélectionner un élève et une séance.</div>";
} else {
    $stmt = mysqli_prepare($connect, "SELECT s.DateSeance, s.EffMax,
                                      (SELECT COUNT(*) FROM inscription i WHERE i.idseance = s.idseance) AS places
                                      FROM seances s WHERE s.idseance = ?");
    mysqli_stmt_bind_param($stmt, 'i', $idseance);
    mysqli_stmt_execute($stmt);
    $seance = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$seance || $seance['DateSeance'] < date('Y-m-d')) {
        echo "<div class='alert alert-error'>La séance est passée ou inexistante.</div>";
    } elseif ((int)$seance['places'] >= (int)$seance['EffMax']) {
        echo "<div class='alert alert-error'>Effectif maximum atteint.</div>";
    } else {
        $stmt = mysqli_prepare($connect, "SELECT 1 FROM inscription WHERE idseance = ? AND ideleve = ?");
        mysqli_stmt_bind_param($stmt, 'ii', $idseance, $ideleve);
        mysqli_stmt_execute($stmt);
        $exists = mysqli_fetch_row(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        if ($exists) {
            echo "<div class='alert alert-error'>Cet élève est déjà inscrit à cette séance.</div>";
        } else {
            $query = "INSERT INTO inscription (idseance, ideleve, note) VALUES (" . (int)$idseance . ", " . (int)$ideleve . ", -1)";
            echo "<pre>" . htmlspecialchars($query) . "</pre>";
            if (mysqli_query($connect, $query)) {
                echo "<div class='alert alert-success'>Inscription enregistrée.</div>";
            } else {
                echo "<div class='alert alert-error'>Inscription impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
            }
        }
    }
}
echo "<div class='actions'><a class='button' href='inscription_eleve.php'>Nouvelle inscription</a></div></div></main>";
mysqli_close($connect);
?>
