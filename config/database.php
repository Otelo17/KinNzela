<?php
// Ce fichier établit la connexion à la base de données MySQL du projet Kin-Nzela.

// Paramètres de connexion à la base de données.
$host = "localhost";
$dbname = "kin_nzela";
$user = "root";
$password = "";

try {
    // Création de l'objet PDO utilisé pour toutes les requêtes SQL.
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $password
    );

    // Activation du mode d'erreur explicite pour faciliter le débogage.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Arrêt du script si la connexion échoue.
    die($e->getMessage());
}
