<?php
echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><title>Gestion auto-école</title><link rel='stylesheet' href='projet.css'></head><body><main class='page'>";

date_default_timezone_set('Europe/Paris');

$dbhost = 'tuxa.sme.utc';
$dbuser = 'nf92a005';
$dbpass = 'gjkQ5QxN3eND';
$dbname = 'nf92a005';

$connect = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$connect) {
    http_response_code(500);
    echo "<div class='alert alert-error'>Connexion à la base de données impossible.</div></main></body></html>";
    exit;
}

mysqli_set_charset($connect, 'utf8mb4');
?>
