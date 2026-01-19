<?php
$servername = "localhost";//nome serveur
$username = "root"; // Nom d'utilisateur MySQL
$password = ""; // Mot de passe MySQL
$dbname = "reclamation";//nome bd

// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Échec de connexion: " . $conn->connect_error);
}

// Vérifier si les données sont envoyées par méthode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si tous les champs requis sont présents
    if (isset($_POST['nom']) && isset($_POST['email']) && isset($_POST['message'])) {
        // Sécuriser les entrées utilisateur
        $nom = $conn->real_escape_string($_POST['nom']);
        $email = $conn->real_escape_string($_POST['email']);
        $message = $conn->real_escape_string($_POST['message']);

        // Requête SQL pour insérer la réclamation
        $sql = "INSERT INTO reclamations (nom, email, message) VALUES ('$nom', '$email', '$message')";

        // Exécuter la requête
        if ($conn->query($sql) === TRUE) {
            // Si succès, afficher une alerte et rediriger
            echo "<script>
                    alert('Merci pour votre réclamation. Nous vous répondrons bientôt.');
                    window.location.href = 'index.html';
                  </script>";
        } else {
            // En cas d'erreur SQL
            echo "Erreur SQL : " . $conn->error;
        }
    } else {
        // Si des champs sont manquants
        echo "Tous les champs doivent être remplis.";
    }
} else {
    // Si la requête n'est pas de type POST
    echo "Requête invalide.";
}

// Fermer la connexion
$conn->close();
?>
