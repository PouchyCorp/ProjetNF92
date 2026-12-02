<?php
include("connexion.php");

$idtheme = $_POST['idtheme'];

if (empty($idtheme)) {
    echo "<p>Il faut sélectionner un thème.</p>";
    exit;
}

$requete_suppression = "UPDATE themes SET supprime=1 WHERE idtheme='$idtheme'";
$resultat_suppression = mysqli_query($connect, $requete_suppression);

if (!$resultat_suppression) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
} else {
    echo "<p>Le thème a été supprimé. Les anciennes séances sont conservées.</p>";
}

mysqli_close($connect);
?>
