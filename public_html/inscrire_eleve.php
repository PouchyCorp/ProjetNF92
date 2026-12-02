<?php
include("connexion.php");

$idseance = $_POST['choixseance'];
$ideleve = $_POST['choixeleve'];

if (empty($idseance) || empty($ideleve)) {
    echo "<p>Il faut sélectionner un élève et une séance.</p>";
    exit;
}

$requete_seance = "SELECT * FROM seances WHERE idseance='$idseance'";
$resultat_seance = mysqli_query($connect, $requete_seance);
$seance = mysqli_fetch_array($resultat_seance, MYSQLI_NUM);

date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

if ($seance[1] < $date) {
    echo "<p>La séance est passée.</p>";
    exit;
}

$requete_inscrits = "SELECT * FROM inscription WHERE idseance='$idseance'";
$resultat_inscrits = mysqli_query($connect, $requete_inscrits);

if (mysqli_num_rows($resultat_inscrits) >= $seance[2]) {
    echo "<p>L'effectif maximum est atteint.</p>";
    exit;
}

$requete_inscription_existante = "SELECT * FROM inscription WHERE idseance='$idseance' AND ideleve='$ideleve'";
$resultat_inscription_existante = mysqli_query($connect, $requete_inscription_existante);

if (mysqli_num_rows($resultat_inscription_existante) > 0) {
    echo "<p>Cet élève est déjà inscrit à cette séance.</p>";
} else {
    $requete_ajout_inscription = "INSERT INTO inscription (idseance, ideleve, note) VALUES ('$idseance','$ideleve',NULL)";
    $resultat_ajout_inscription = mysqli_query($connect, $requete_ajout_inscription);

    if (!$resultat_ajout_inscription) {
        echo "<p>La requête n'a pas pu aboutir.</p>";
    } else {
        echo "<p>L'inscription a été enregistrée.</p>";
    }
}

mysqli_close($connect);
?>
