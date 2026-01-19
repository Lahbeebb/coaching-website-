<?php
$host = 'localhost';  // serveur de base de données
$dbname = 'sport';  // Le nom de la base de données
$username = 'root';  //  nom d'utilisateur de bd
$password = '';  //  mot de passe de bd

try {
    // Création de la connexion PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // Définir le mode d'erreur de PDO pour afficher les exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 
} catch (PDOException $e) {
    // Si la connexion échoue, afficher l'erreur
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}
?>
