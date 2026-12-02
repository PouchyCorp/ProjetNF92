<?php
include("connexion.php");

echo "<h1>Désinscrire un élève</h1>";
echo "<form method='post' action='desinscription_seance.php'>";
echo "<label>Élève :</label><br>";
echo "<select name='ideleve' required>";

$requete_eleves = "SELECT * FROM eleves";
$resultat_eleves = mysqli_query($connect, $requete_eleves);

while ($eleve = mysqli_fetch_array($resultat_eleves, MYSQLI_NUM)) {
    echo "<option value='$eleve[0]'>$eleve[1] $eleve[2]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Choisir les séances'>";
echo "</form>";

if (!empty($_POST['ideleve'])) {
    $ideleve = $_POST['ideleve'];
    date_default_timezone_set('Europe/Paris');
    $today = date("Y-m-d");


    // J'ai utlisé specifiquement INNER JOIN pour ne récupérer que les séances auxquelles l'élève est inscrit et qui sont à venir. 
    $requete_seances_eleve = "SELECT * FROM inscription
               JOIN seances ON inscription.idseance=seances.idseance
               JOIN themes ON seances.idtheme=themes.idtheme
               WHERE inscription.ideleve='$ideleve'
               AND seances.DateSeance>='$today'";
    $resultat_seances_eleve = mysqli_query($connect, $requete_seances_eleve);


    // on passe par un input caché pour transmettre l'id de l'élève à la page de désinscription
    echo "<form method='post' action='desinscrire_seance.php'>";
    echo "<input type='hidden' name='ideleve' value='$ideleve'>";
    echo "<select name='idseance' required>";

    while ($seance_eleve = mysqli_fetch_array($resultat_seances_eleve, MYSQLI_NUM)) {
        echo "<option value='$seance_eleve[0]'>$seance_eleve[8] - $seance_eleve[4]</option>";
    }

    echo "</select>";
    echo "<br><input type='submit' value='Désinscrire'>";
    echo "</form>";
}

mysqli_close($connect);
?>
