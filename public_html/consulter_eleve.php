<?php
include("connexion.php");

$ideleve = $_POST['ideleve'];

if (empty($ideleve)) {
    echo "<p>Il faut sélectionner un élève.</p>";
    exit;
}

$query = "SELECT * FROM eleves WHERE ideleve='$ideleve'";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

echo "<h1>Informations de l'élève</h1>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Date de naissance</th><th>Date d'inscription</th></tr>";

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) { // afficher les informations de l'élève sélectionné dans le tableau (c'était laborieux)
    echo "<tr>";
    echo "<td>$row[0]</td>";
    echo "<td>$row[1]</td>";
    echo "<td>$row[2]</td>";
    echo "<td>$row[3]</td>";
    echo "<td>$row[4]</td>";
    echo "</tr>";
}

echo "</table>";
mysqli_close($connect);
?>
