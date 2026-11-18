<?php
require_once 'connexion.php';

// Liste uniquement les séances futures auxquelles l'élève est inscrit.
$ideleve = filter_input(INPUT_POST, 'ideleve', FILTER_VALIDATE_INT);
$today = date('Y-m-d');
echo "<main class='page'><h1>Séances à venir</h1>";
if (!$ideleve) echo "<div class='alert alert-error'>Élève invalide.</div>";
else {
    $query = "SELECT s.idseance, s.DateSeance, s.EffMax, t.nom
              FROM inscription i
              INNER JOIN seances s ON i.idseance = s.idseance
              INNER JOIN themes t ON s.idtheme = t.idtheme
              WHERE i.ideleve = " . (int)$ideleve . " AND s.DateSeance >= '$today'
              ORDER BY s.DateSeance, t.nom";
    $result = mysqli_query($connect, $query);
    if (!$result) echo "<div class='alert alert-error'>Erreur : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
    elseif (mysqli_num_rows($result) === 0) echo "<div class='alert alert-error'>Aucune séance future.</div>";
    else {
        echo "<div class='card table-wrap'><table><thead><tr><th>Date</th><th>Thème</th><th>Effectif max.</th></tr></thead><tbody>";
        while ($row = mysqli_fetch_assoc($result)) echo "<tr><td>" . htmlspecialchars($row['DateSeance']) . "</td><td>" . htmlspecialchars($row['nom']) . "</td><td>" . (int)$row['EffMax'] . "</td></tr>";
        echo "</tbody></table></div>";
    }
}
echo "<div class='actions'><a class='button' href='visualisation_calendrier_eleve.php'>Retour</a></div></main>";
mysqli_close($connect);
?>
