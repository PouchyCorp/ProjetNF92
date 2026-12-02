<?php
include("connexion.php");

$idseance = $_POST['idseance'];
$requete_inscriptions = "SELECT * FROM inscription WHERE idseance='$idseance'";
$resultat_inscriptions = mysqli_query($connect, $requete_inscriptions);

if (!$resultat_inscriptions) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

while ($inscription = mysqli_fetch_array($resultat_inscriptions, MYSQLI_NUM)) {
    $ideleve = $inscription[1];
    $champ_note = "note_$ideleve";
    $champ_sans_note = "sans_note_$ideleve";

    if (isset($_POST[$champ_sans_note])) {
        $requete_mise_a_jour_note = "UPDATE inscription SET note=NULL WHERE ideleve='$ideleve' AND idseance='$idseance'";
        $resultat_mise_a_jour_note = mysqli_query($connect, $requete_mise_a_jour_note);

        if (!$resultat_mise_a_jour_note) {
            echo "<p>La requête n'a pas pu aboutir.</p>";
        }
    } elseif (isset($_POST[$champ_note]) && $_POST[$champ_note] !== '') {
        $note = $_POST[$champ_note];

        if ($note >= 0 && $note <= 40) {
            $requete_mise_a_jour_note = "UPDATE inscription SET note=$note WHERE ideleve='$ideleve' AND idseance='$idseance'";
            $resultat_mise_a_jour_note = mysqli_query($connect, $requete_mise_a_jour_note);

            if (!$resultat_mise_a_jour_note) {
                echo "<p>La requête n'a pas pu aboutir.</p>";
            }
        } else {
            echo "<p>Une note doit être comprise entre 0 et 40.</p>";
        }
    }
}

echo "<p>Les notes ont été mises à jour.</p>";
mysqli_close($connect);
?>
