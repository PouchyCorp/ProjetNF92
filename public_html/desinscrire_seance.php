<?php
include("connexion.php");

$idseance = $_POST['idseance'];
$ideleve = $_POST['ideleve'];

date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

$query1 = "SELECT * FROM seances WHERE idseance='$idseance'";
$result1 = mysqli_query($connect, $query1);
$row1 = mysqli_fetch_array($result1, MYSQLI_NUM);

if ($row1[1] < $date) {
    echo "<p>Impossible de désinscrire un élève d'une séance passée.</p>";
} else {
    $query2 = "DELETE FROM inscription WHERE idseance='$idseance' AND ideleve='$ideleve'";
    echo "<br>$query2<br>";
    $result2 = mysqli_query($connect, $query2);

    if (!$result2) {
        echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    } else {
        echo "<p>L'élève a été désinscrit.</p>";
    }
}

mysqli_close($connect);
?>
