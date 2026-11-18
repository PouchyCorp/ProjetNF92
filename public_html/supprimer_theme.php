<?php
require_once 'connexion.php';

// Met à jour le booléen supprime au lieu de supprimer le tuple.
$idtheme = filter_input(INPUT_POST, 'idtheme', FILTER_VALIDATE_INT);
echo "<main class='page'><h1>Suppression du thème</h1><div class='card'>";
if (!$idtheme) {
    echo "<div class='alert alert-error'>Sélection invalide.</div>";
} else {
    $query = "UPDATE themes SET supprime = 1 WHERE idtheme = " . (int)$idtheme;
    echo "<pre>" . htmlspecialchars($query) . "</pre>";
    if (mysqli_query($connect, $query)) {
        echo "<div class='alert alert-success'>Thème désactivé. Les anciennes séances restent conservées.</div>";
    } else {
        echo "<div class='alert alert-error'>Suppression impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
    }
}
echo "</div></main>";
mysqli_close($connect);
?>
