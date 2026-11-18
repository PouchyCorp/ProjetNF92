<?php
include("connexion.php");

$idtheme = $_POST['idtheme'];

if (empty($idtheme)) {
    echo "<p>Il faut sélectionner un thème.</p>";
    exit;
}

$query = "UPDATE themes SET supprime=1 WHERE idtheme='$idtheme'";
echo "<br>$query<br>";
$result = mysqli_query($connect, $query);

if (!$result) {
    echo "<p>La requête n'a pas pu aboutir :</p>".mysqli_error($connect);
} else {
    echo "<p>Le thème a été supprimé. Les anciennes séances sont conservées.</p>";
}

mysqli_close($connect);
?>
