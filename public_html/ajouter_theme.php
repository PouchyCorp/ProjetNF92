<?php
include("connexion.php");

$nom = $_POST['nom'];
$descriptif = $_POST['descriptif'];

$nom = mysqli_real_escape_string($connect, $nom);
$descriptif = mysqli_real_escape_string($connect, $descriptif);

if (empty($nom) || empty($descriptif)) {
    echo "<p>Un champ est vide.</p>";
    exit;
}

// Cherche un thème ayant déjà ce nom
$requete_theme_existant = "SELECT * FROM themes WHERE nom='$nom'";
$resultat_theme_existant = mysqli_query($connect, $requete_theme_existant);

if (!$resultat_theme_existant) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

if (mysqli_num_rows($resultat_theme_existant) > 0) {
    $theme_existant = mysqli_fetch_array($resultat_theme_existant, MYSQLI_NUM);

    if ($theme_existant[2] == 1) {
        $requete_reactivation_theme = "UPDATE themes SET supprime=0, descriptif='$descriptif' WHERE idtheme='$theme_existant[0]'";
        $resultat_reactivation_theme = mysqli_query($connect, $requete_reactivation_theme);

        if (!$resultat_reactivation_theme) {
            echo "<p>La requête n'a pas pu aboutir.</p>";
        } else {
            echo "<p>Le thème a été réactivé.</p>";
        }
    } else {
        echo "<p>Ce thème existe déjà et est actif.</p>";
    }
} else {
    $requete_ajout_theme = "INSERT INTO themes VALUES (NULL,'$nom',0,'$descriptif')";
    $resultat_ajout_theme = mysqli_query($connect, $requete_ajout_theme);

    if (!$resultat_ajout_theme) {
        echo "<p>La requête n'a pas pu aboutir.</p>";
    } else {
        echo "<p>Le thème a été ajouté.</p>";
    }
}

mysqli_close($connect);
?>
