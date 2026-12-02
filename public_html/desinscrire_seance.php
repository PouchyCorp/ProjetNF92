<?php
include("connexion.php");

$idseance = $_POST['idseance'];
$ideleve = $_POST['ideleve'];

date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

$requete_seance = "SELECT * FROM seances WHERE idseance='$idseance'";
$resultat_seance = mysqli_query($connect, $requete_seance);
$seance = mysqli_fetch_array($resultat_seance, MYSQLI_NUM);

if ($seance[1] < $date) {
    echo "<p>Impossible de désinscrire un élève d'une séance passée.</p>";
} else {
    $requete_desinscription = "DELETE FROM inscription WHERE idseance='$idseance' AND ideleve='$ideleve'";
    $resultat_desinscription = mysqli_query($connect, $requete_desinscription);

    if (!$resultat_desinscription) {
        echo "<p>La requête n'a pas pu aboutir.</p>";
    } else {
        echo "<p>L'élève a été désinscrit.</p>";
    }
}

mysqli_close($connect);
?>
