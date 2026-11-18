<?php
date_default_timezone_set('Europe/Paris');

// Remplacez les valeurs par celles fournies pour votre compte UTC.
$dbhost = getenv('NF92_DB_HOST') ?: 'tuxa.sme.utc';
$dbuser = getenv('NF92_DB_USER') ?: 'nf92SXXX';
$dbpass = getenv('NF92_DB_PASS') ?: '';
$dbname = getenv('NF92_DB_NAME') ?: 'nf92SXXX';

$connect = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$connect) {
    http_response_code(500);
    echo "<main class='page'><div class='alert alert-error'>Connexion à la base de données impossible.</div></main>";
    exit;
}

mysqli_set_charset($connect, 'utf8mb4');
?>
