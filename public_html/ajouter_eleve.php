<?php
// Date d'inscription
date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

// Connexion à la base
include("connexion.php");

// Récupération des données
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$datenais = $_POST['dateNaiss'];

$nom = mysqli_real_escape_string($connect, $nom);
$prenom = mysqli_real_escape_string($connect, $prenom);

// Vérification des champs
if (empty($nom) || empty($prenom) || empty($datenais)) {
    echo "<p>Un champ est vide.</p>";
    echo "<input type='button' onclick=\"window.location='ajout_eleve.html'\" value='Ajouter un élève'>";
    exit;
}

// Vérification de la date de naissance
if ($datenais > $date) {
    echo "<p>La date de naissance est dans le futur.</p>";
    exit;
}

// Vérification du même nom et prénom
$requete_eleve_existant = "SELECT * FROM eleves WHERE nom='$nom' AND prenom='$prenom'";
$resultat_eleve_existant = mysqli_query($connect, $requete_eleve_existant);

if (!$resultat_eleve_existant) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

if (mysqli_num_rows($resultat_eleve_existant) > 0) {
    echo "<p>Un élève porte déjà le même nom et prénom. Confirmez-vous l'ajout ?</p>";
    echo "<table border='1'>";
    echo "<tr><th>Nom</th><th>Prénom</th><th>Date de naissance</th></tr>";
    echo "<tr><td>$nom</td><td>$prenom</td><td>$datenais</td></tr>";
    echo "</table>";
    echo "<form action='valider_eleve.php' method='post'>";
    echo "<input type='hidden' name='nom' value='$nom'>";
    echo "<input type='hidden' name='prenom' value='$prenom'>";
    echo "<input type='hidden' name='datenais' value='$datenais'>";
    echo "<input type='submit' value='Valider'>";
    echo "</form>";
} else {
    $requete_ajout_eleve = "INSERT INTO eleves VALUES (NULL,'$nom','$prenom','$datenais','$date')";
    $resultat_ajout_eleve = mysqli_query($connect, $requete_ajout_eleve);

    if (!$resultat_ajout_eleve) {
        echo "<p>La requête n'a pas pu aboutir.</p>";
    } else {
        echo "<p>L'élève $nom $prenom a été ajouté.</p>";
    }
}

mysqli_close($connect);
?>
