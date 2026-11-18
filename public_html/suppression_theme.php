<?php
include("connexion.php");

$query = "SELECT * FROM themes WHERE supprime=0 ORDER BY nom";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
    exit;
}

echo "<h1>Supprimer un thème</h1>";
echo "<form method='post' action='supprimer_theme.php'>";
echo "<select name='idtheme' size='5'>";

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
    echo "<option value='$row[0]'>$row[1]</option>";
}

echo "</select>";
echo "<br><input type='submit' value='Supprimer'>";
echo "</form>";

mysqli_close($connect);
?>
