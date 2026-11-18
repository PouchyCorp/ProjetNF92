<?php
require_once 'connexion.php';

// Construit un champ de saisie pour chaque élève inscrit.
$idseance = filter_input(INPUT_POST, 'choixseancefaite', FILTER_VALIDATE_INT);

echo "<!DOCTYPE html>";
echo "<html lang='fr'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1'>";
echo "<title>Saisie des notes</title>";
echo "<link rel='stylesheet' href='projet.css'>";
echo "</head>";
echo "<body>";
echo "<main class='page'>";
echo "<h1>Notes de la séance</h1>";

if (!$idseance) {
    echo "<div class='alert alert-error'>Séance invalide.</div>";
} else {
    $stmt = mysqli_prepare(
        $connect,
        "SELECT s.DateSeance, t.nom
         FROM seances s
         INNER JOIN themes t ON s.idtheme = t.idtheme
         WHERE s.idseance = ?"
    );
    mysqli_stmt_bind_param($stmt, 'i', $idseance);
    mysqli_stmt_execute($stmt);
    $session = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$session) {
        echo "<div class='alert alert-error'>Séance introuvable.</div>";
    } elseif ($session['DateSeance'] >= date('Y-m-d')) {
        echo "<div class='alert alert-error'>Seules les séances passées peuvent être notées.</div>";
    } else {
        $stmt = mysqli_prepare(
            $connect,
            "SELECT e.ideleve, e.nom, e.prenom, i.note
             FROM inscription i
             INNER JOIN eleves e ON i.ideleve = e.ideleve
             WHERE i.idseance = ?
             ORDER BY e.nom, e.prenom"
        );
        mysqli_stmt_bind_param($stmt, 'i', $idseance);
        mysqli_stmt_execute($stmt);
        $students = mysqli_stmt_get_result($stmt);
        echo "<p>" . htmlspecialchars($session['nom'] . ' - ' . $session['DateSeance']) . "</p>";

        if (mysqli_num_rows($students) === 0) {
            echo "<div class='alert alert-error'>Aucun élève inscrit à cette séance.</div>";
        } else {
            echo "<form class='card' method='post' action='noter_eleves.php'>";
            echo "<input type='hidden' name='idseance' value='" . (int)$idseance . "'>";
            echo "<div class='table-wrap'>";
            echo "<table>";
            echo "<thead><tr><th>Élève</th><th>Nombre de fautes (0 à 40)</th></tr></thead>";
            echo "<tbody>";

            while ($student = mysqli_fetch_assoc($students)) {
                $value = (int)$student['note'] >= 0 ? (int)$student['note'] : '';
                echo "<tr>";
                echo "<td>" . htmlspecialchars($student['nom'] . ' ' . $student['prenom']) . "</td>";
                echo "<td>";
                echo "<input type='number' name='note[" . (int)$student['ideleve'] . "]'";
                echo " min='0' max='40' value='" . htmlspecialchars((string)$value) . "' required>";
                echo "</td>";
                echo "</tr>";
            }

            echo "</tbody></table>";
            echo "</div>";
            echo "<div class='actions'>";
            echo "<button type='submit'>Enregistrer les notes</button>";
            echo "</div>";
            echo "</form>";
        }
        mysqli_stmt_close($stmt);
    }
}

echo "</main>";
echo "</body>";
echo "</html>";

mysqli_close($connect);
?>
