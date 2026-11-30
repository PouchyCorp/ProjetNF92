<?php
include("connexion.php");

echo "<h1>Désinscrire un élève</h1>";
echo "<form method='post' action='desinscription_seance.php'>";
echo "<label>Élève :</label><br>";
echo "<select name='ideleve' size='5'>";

$query1 = "SELECT * FROM eleves";
$result1 = mysqli_query($connect, $query1);

while ($row1 = mysqli_fetch_array($result1, MYSQLI_NUM)) {
    echo "<option value='$row1[0]'>$row1[1] $row1[2]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Choisir les séances'>";
echo "</form>";

if (!empty($_POST['ideleve'])) {
    $ideleve = $_POST['ideleve'];
    date_default_timezone_set('Europe/Paris');
    $today = date("Y-m-d");


    // J'ai utlisé specifiquement INNER JOIN pour ne récupérer que les séances auxquelles l'élève est inscrit et qui sont à venir. 
    $query2 = "SELECT * FROM inscription
               JOIN seances ON inscription.idseance=seances.idseance
               JOIN themes ON seances.idtheme=themes.idtheme
               WHERE inscription.ideleve='$ideleve'
               AND seances.DateSeance>='$today'";
    $result2 = mysqli_query($connect, $query2);


    // on passe par un input caché pour transmettre l'id de l'élève à la page de désinscription
    echo "<form method='post' action='desinscrire_seance.php'>";
    echo "<input type='hidden' name='ideleve' value='$ideleve'>";
    echo "<select name='idseance' size='5'>";

    while ($row2 = mysqli_fetch_array($result2, MYSQLI_NUM)) { // afficher les séances à venir auxquelles l'élève est inscrit
        echo "<option value='$row2[0]'>$row2[8] - $row2[4]</option>";
    }

    echo "</select>";
    echo "<br><input type='submit' value='Désinscrire'>";
    echo "</form>";
}

mysqli_close($connect);
?>
