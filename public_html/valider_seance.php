<?php
include("connexion.php");

$idseance = $_POST['choixseancefaite'];

date_default_timezone_set('Europe/Paris');
$date = date("Y-m-d");

$query1 = "SELECT * FROM seances WHERE idseance='$idseance'";
$result1 = mysqli_query($connect, $query1);

if (!$result1) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

$row1 = mysqli_fetch_array($result1, MYSQLI_NUM);

if (!$row1) {
    echo "<p>Séance introuvable.</p>";
    exit;
}

if ($row1[1] >= $date) {
    echo "<p>Seules les séances passées peuvent être notées.</p>";
    exit;
}

$query2 = "SELECT * FROM inscription INNER JOIN eleves
           ON inscription.ideleve=eleves.ideleve
           WHERE inscription.idseance='$idseance'";
$result2 = mysqli_query($connect, $query2);

if (!$result2) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

echo "<h1>Notes de la séance</h1>";
echo "<form method='post' action='noter_eleves.php'>";
echo "<input type='hidden' name='idseance' value='$idseance'>";
echo "<table border='1'>";
echo "<tr><th>Élève</th><th>Nombre de fautes (0 à 40)</th></tr>";

while ($row2 = mysqli_fetch_array($result2, MYSQLI_NUM)) {
    $ideleve = $row2[1];
    $note = $row2[2];

    if ($note < 0) {
        $note = "";
    }

    echo "<tr>";
    echo "<td>".$row2[4]." ".$row2[5]."</td>";
    echo "<td><input type='number' name='note_$ideleve' min='0' max='40' value='$note'></td>";
    echo "</tr>";
}

echo "</table>";
echo "<br><input type='submit' value='Enregistrer les notes'>";
echo "</form>";

mysqli_close($connect);
?>
