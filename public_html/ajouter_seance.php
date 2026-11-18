<?php
require_once 'connexion.php';

// Les trois saisies sont vérifiées avant toute insertion.
$idtheme = filter_input(INPUT_POST, 'menuChoixTheme', FILTER_VALIDATE_INT);
$dateSeance = trim((string)($_POST['DateSeance'] ?? ''));
$effMax = filter_input(INPUT_POST, 'EffMax', FILTER_VALIDATE_INT);

echo "<main class='page'><h1>Création de la séance</h1><div class='card'>";
if (!$idtheme || !$effMax || $effMax < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateSeance)) {
    echo "<div class='alert alert-error'>Veuillez renseigner un thème, une date valide et un effectif positif.</div>";
} elseif ($dateSeance < date('Y-m-d')) {
    echo "<div class='alert alert-error'>Une séance ne peut pas être créée dans le passé.</div>";
} else {
    $stmt = mysqli_prepare($connect, "SELECT idtheme FROM themes WHERE idtheme = ? AND supprime = 0");
    mysqli_stmt_bind_param($stmt, 'i', $idtheme);
    mysqli_stmt_execute($stmt);
    $active = mysqli_fetch_row(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$active) {
        echo "<div class='alert alert-error'>Le thème sélectionné n'est pas actif.</div>";
    } else {
        $stmt = mysqli_prepare($connect, "SELECT idseance FROM seances WHERE DateSeance = ? AND idtheme = ?");
        mysqli_stmt_bind_param($stmt, 'si', $dateSeance, $idtheme);
        mysqli_stmt_execute($stmt);
        $duplicate = mysqli_fetch_row(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);
        if ($duplicate) {
            echo "<div class='alert alert-error'>Une séance existe déjà pour ce thème à cette date.</div>";
        } else {
            $query = "INSERT INTO seances (DateSeance, EffMax, idtheme) VALUES ('" . mysqli_real_escape_string($connect, $dateSeance) . "', " . (int)$effMax . ", " . (int)$idtheme . ")";
            echo "<pre>" . htmlspecialchars($query) . "</pre>";
            if (mysqli_query($connect, $query)) {
                echo "<div class='alert alert-success'>Séance créée avec succès.</div>";
            } else {
                echo "<div class='alert alert-error'>Création impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
            }
        }
    }
}
echo "<div class='actions'><a class='button' href='ajout_seance.php'>Nouvelle séance</a></div></div></main>";
mysqli_close($connect);
?>
