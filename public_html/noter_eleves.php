<?php
include("connexion.php");

$idseance = $_POST['idseance'];
$query1 = "SELECT * FROM inscription WHERE idseance='$idseance'";
$result1 = mysqli_query($connect, $query1);

if (!$result1) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

while ($row1 = mysqli_fetch_array($result1, MYSQLI_NUM)) {
    $ideleve = $row1[1];
    $name = "note_$ideleve";

    if (isset($_POST[$name]) && $_POST[$name] !== '') {
        $note = $_POST[$name];

        if ($note >= 0 && $note <= 40) {
            $query2 = "UPDATE inscription SET note=$note WHERE ideleve='$ideleve' AND idseance='$idseance'";
            echo "<br>$query2<br>";
            $result2 = mysqli_query($connect, $query2);

            if (!$result2) {
                echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
            }
        } else {
            echo "<p>Une note doit être comprise entre 0 et 40.</p>";
        }
    }
}

echo "<p>Les notes ont été mises à jour.</p>";
mysqli_close($connect);
?>
