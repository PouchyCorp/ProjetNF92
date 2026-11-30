<?php
date_default_timezone_set('Europe/Paris');

// Remplacez les valeurs par celles fournies pour votre compte UTC.
$dbhost = 'tuxa.sme.utc';
$dbuser = 'nf92a005';
$dbpass = 'gjkQ5QxN3eND';
$dbname = 'nf92a005';

$connect = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$connect) {
    http_response_code(500);
    echo "<main class='page'><div class='alert alert-error'>Connexion à la base de données impossible.</div></main>";
    exit;
}

mysqli_set_charset($connect, 'utf8mb4');
?>
