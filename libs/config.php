<?php

$BDD_host = getenv('DB_HOST') ?: 'localhost';
$BDD_base = getenv('DB_NAME') ?: 'FOOTSTATS';
$BDD_user = getenv('DB_USER') ?: 'footstats';
$BDD_password = getenv('DB_PASS') ?: '';

date_default_timezone_set('Europe/Paris');
try {
    $pdo = new PDO("mysql:host=$BDD_host;dbname=$BDD_base;charset=utf8", $BDD_user, $BDD_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

?>
