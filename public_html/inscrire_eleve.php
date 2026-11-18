<?php
include("connexion.php");

$idseance = $_POST['choixseance'];
$ideleve = $_POST['choixeleve'];

if (empty($idseance) || empty($ideleve)) {
    echo "<p>Il faut sélectionner un élève et une séance.</p>";
    exit;
}

$query1 = "SELECT * FROM seances WHERE idseance='$idseance'";
$result1 = mysqli_query($connect, $query1);
$row1 = mysqli_fetch_array($result1, MYSQLI_NUM);

date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

if ($row1[1] < $date) {
    echo "<p>La séance est passée.</p>";
    exit;
}

$query2 = "SELECT * FROM inscription WHERE idseance='$idseance'";
$result2 = mysqli_query($connect, $query2);

if (mysqli_num_rows($result2) >= $row1[2]) {
    echo "<p>L'effectif maximum est atteint.</p>";
    exit;
}

$query3 = "SELECT * FROM inscription WHERE idseance='$idseance' AND ideleve='$ideleve'";
$result3 = mysqli_query($connect, $query3);

if (mysqli_num_rows($result3) > 0) {
    echo "<p>Cet élève est déjà inscrit à cette séance.</p>";
} else {
    $query4 = "INSERT INTO inscription VALUES ('$idseance','$ideleve',-1)";
    echo "<br>$query4<br>";
    $result4 = mysqli_query($connect, $query4);

    if (!$result4) {
        echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    } else {
        echo "<p>L'inscription a été enregistrée.</p>";
    }
}

mysqli_close($connect);
?>
