<?php
include("connexion.php");

$idseance = $_POST['choixseancefaite'];

date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

$requete_seance = "SELECT * FROM seances WHERE idseance='$idseance'";
$resultat_seance = mysqli_query($connect, $requete_seance);

if (!$resultat_seance) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

$seance = mysqli_fetch_array($resultat_seance, MYSQLI_NUM);

if (!$seance) {
    echo "<p>Séance introuvable.</p>";
    exit;
}

if ($seance[1] >= $date) {
    echo "<p>Seules les séances passées peuvent être notées.</p>";
    exit;
}

$requete_eleves_inscrits = "SELECT * FROM inscription INNER JOIN eleves
           ON inscription.ideleve=eleves.ideleve
           WHERE inscription.idseance='$idseance'";
$resultat_eleves_inscrits = mysqli_query($connect, $requete_eleves_inscrits);

if (!$resultat_eleves_inscrits) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

echo "<h1>Notes de la séance</h1>";
echo "<form method='post' action='noter_eleves.php'>";
echo "<input type='hidden' name='idseance' value='$idseance'>";
echo "<table border='1'>";
echo "<tr><th>Élève</th><th>Nombre de fautes (0 à 40)</th></tr>";

while ($eleve_inscrit = mysqli_fetch_array($resultat_eleves_inscrits, MYSQLI_NUM)) {
    $ideleve = $eleve_inscrit[1];
    $note = $eleve_inscrit[2];

    if ($note === null || $note < 0) {
        $note = "";
    }

    $champ_sans_note = "sans_note_$ideleve";
    $case_sans_note = $eleve_inscrit[2] === null || $eleve_inscrit[2] < 0 ? "checked" : "";

    echo "<tr>";
    echo "<td>".$eleve_inscrit[4]." ".$eleve_inscrit[5]."</td>";
    echo "<td>
        <input type='number' name='note_$ideleve' min='0' max='40' value='$note'>
        <label><input type='checkbox' name='$champ_sans_note' value='1' $case_sans_note> Sans note (NULL)</label>
    </td>";
}

echo "</table>";
echo "<br><input type='submit' value='Enregistrer les notes'>";
echo "</form>";

mysqli_close($connect);
?>
