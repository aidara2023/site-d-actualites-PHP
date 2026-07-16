<?php
// Connexion à la base de données mglsi_news via PDO
$host    = 'localhost';
$db      = 'mglsi_news';
$user    = 'mglsi_user';   // utilisateur créé dans le fichier .sql (GRANT ...)
$pass    = 'passer';       // mot de passe défini dans le fichier .sql
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // En dev on peut afficher l'erreur, en prod on loggerait plutôt
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
