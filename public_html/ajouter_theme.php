<?php
require_once 'connexion.php';

// Recherche d'abord le thème afin de le réactiver si nécessaire.
$nom = trim((string)($_POST['nom'] ?? ''));
$descriptif = trim((string)($_POST['descriptif'] ?? ''));
echo "<main class='page'><h1>Ajout du thème</h1><div class='card'>";
if ($nom === '' || mb_strlen($nom) > 30 || $descriptif === '') {
    echo "<div class='alert alert-error'>Le nom et le descriptif sont obligatoires.</div>";
} else {
    $stmt = mysqli_prepare($connect, "SELECT idtheme, supprime FROM themes WHERE nom = ?");
    mysqli_stmt_bind_param($stmt, 's', $nom);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $theme = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($theme) {
        if ((int)$theme['supprime'] === 1) {
            $query = "UPDATE themes SET supprime = 0, descriptif = '" . mysqli_real_escape_string($connect, $descriptif) . "' WHERE idtheme = " . (int)$theme['idtheme'];
            echo "<pre>" . htmlspecialchars($query) . "</pre>";
            $ok = mysqli_query($connect, $query);
            echo $ok ? "<div class='alert alert-success'>Thème réactivé avec succès.</div>" : "<div class='alert alert-error'>Réactivation impossible.</div>";
        } else {
            echo "<div class='alert alert-error'>Ce thème existe déjà et est déjà actif.</div>";
        }
    } else {
        $query = "INSERT INTO themes (nom, supprime, descriptif) VALUES ('" . mysqli_real_escape_string($connect, $nom) . "', 0, '" . mysqli_real_escape_string($connect, $descriptif) . "')";
        echo "<pre>" . htmlspecialchars($query) . "</pre>";
        $ok = mysqli_query($connect, $query);
        echo $ok ? "<div class='alert alert-success'>Thème ajouté avec succès.</div>" : "<div class='alert alert-error'>Ajout impossible : " . htmlspecialchars(mysqli_error($connect)) . "</div>";
    }
}
echo "<div class='actions'><a class='button' href='ajout_theme.html'>Ajouter un autre thème</a></div></div></main>";
mysqli_close($connect);
?>
