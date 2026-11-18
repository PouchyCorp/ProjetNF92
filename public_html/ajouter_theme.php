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
$verif = "SELECT * FROM themes WHERE nom='$nom'";
$result = mysqli_query($connect, $verif);

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_array($result, MYSQLI_NUM);

    if ($row[2] == 1) {
        $query = "UPDATE themes SET supprime=0, descriptif='$descriptif' WHERE idtheme='$row[0]'";
        echo "<br>$query<br>";
        $result2 = mysqli_query($connect, $query);

        if (!$result2) {
            echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
        } else {
            echo "<p>Le thème a été réactivé.</p>";
        }
    } else {
        echo "<p>Ce thème existe déjà et est actif.</p>";
    }
} else {
    $query = "INSERT INTO themes VALUES (NULL,'$nom',0,'$descriptif')";
    echo "<br>$query<br>";
    $result2 = mysqli_query($connect, $query);

    if (!$result2) {
        echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    } else {
        echo "<p>Le thème a été ajouté.</p>";
    }
}

mysqli_close($connect);
?>
