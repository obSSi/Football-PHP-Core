<?php
$host = 'localhost';
$dbname = 'tpfootball';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Créer la base si absente
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE $dbname");

    // Créer les tables si absentes
    $pdo->exec(file_get_contents(__DIR__ . '/../install.sql'));

} catch (PDOException $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}
?>