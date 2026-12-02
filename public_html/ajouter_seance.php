<?php
date_default_timezone_set('Europe/Paris');
$datemin = date("Y-m-d");

include("connexion.php");

$date = $_POST['datese'];
$effmax = $_POST['effmax'];
$idtheme = $_POST['menuChoixTheme'];

if (empty($date) || empty($effmax) || empty($idtheme)) {
    echo "<p>Un champ est vide.</p>";
    exit;
}

if ($date < $datemin) {
    echo "<p>La séance ne peut pas être créée dans le passé.</p>";
    exit;
}

$requete_seance_existante = "SELECT * FROM seances WHERE idtheme='$idtheme' AND DateSeance='$date'";
$resultat_seance_existante = mysqli_query($connect, $requete_seance_existante);

if (!$resultat_seance_existante) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

if (mysqli_num_rows($resultat_seance_existante) > 0) {
    echo "<p>Il existe déjà une séance pour ce thème à cette date.</p>";
} else {
    $requete_ajout_seance = "INSERT INTO seances VALUES (NULL,'$date','$effmax','$idtheme')";
    $resultat_ajout_seance = mysqli_query($connect, $requete_ajout_seance);

    if (!$resultat_ajout_seance) {
        echo "<p>La requête n'a pas pu aboutir.</p>";
    } else {
        echo "<p>Une nouvelle séance a été créée.</p>";
    }
}

mysqli_close($connect);
?>
