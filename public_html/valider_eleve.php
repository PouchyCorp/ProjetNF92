<?php
date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

include("connexion.php");

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$datenais = $_POST['datenais'];

$nom = mysqli_real_escape_string($connect, $nom);
$prenom = mysqli_real_escape_string($connect, $prenom);

$query = "INSERT INTO eleves VALUES (NULL,'$nom','$prenom','$datenais','$date')";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
} else {
    echo "<p>L'élève $nom $prenom né(e) le $datenais a été ajouté.</p>";
}

mysqli_close($connect);
?>
