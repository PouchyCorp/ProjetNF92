<?php
include("connexion.php");

$ideleve = $_POST['ideleve'];

if (empty($ideleve)) {
    echo "<p>Il faut sélectionner un élève.</p>";
    exit;
}

$requete_eleve = "SELECT * FROM eleves WHERE ideleve='$ideleve'";
$resultat_eleve = mysqli_query($connect, $requete_eleve);

if (!$resultat_eleve) {
    echo "<p>La requête n'a pas pu aboutir.</p>";
    exit;
}

echo "<h1>Informations de l'élève</h1>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Date de naissance</th><th>Date d'inscription</th></tr>";

while ($eleve = mysqli_fetch_array($resultat_eleve, MYSQLI_NUM)) {
    echo "<tr>";
    echo "<td>$eleve[0]</td>";
    echo "<td>$eleve[1]</td>";
    echo "<td>$eleve[2]</td>";
    echo "<td>$eleve[3]</td>";
    echo "<td>$eleve[4]</td>";
    echo "</tr>";
}

echo "</table>";
mysqli_close($connect);
?>
