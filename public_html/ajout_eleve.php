<?php
    $nom = $_GET['nom'];
    $prenom = $_GET['prenom'];
    $date_naissance = $_GET['date_naissance'];
    $email = $_GET['email'];
    $telephone = $_GET['telephone'];

    $myfile = fopen("eleves.txt", "a");
    fwrite($myfile, "$nom,$prenom,$date_naissance,$email,$telephone\n");
    fclose($myfile);

    echo "Élève ajouté avec succès.";
?>