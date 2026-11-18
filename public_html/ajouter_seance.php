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

$verif = "SELECT * FROM seances WHERE idtheme='$idtheme' AND DateSeance='$date'";
$result = mysqli_query($connect, $verif);

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    echo "<p>Il existe déjà une séance pour ce thème à cette date.</p>";
} else {
    $query = "INSERT INTO seances VALUES (NULL,'$date','$effmax','$idtheme')";
    echo "<br>$query<br>";
    $result2 = mysqli_query($connect, $query);

    if (!$result2) {
        echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    } else {
        echo "<p>Une nouvelle séance a été créée.</p>";
    }
}

mysqli_close($connect);
?>
