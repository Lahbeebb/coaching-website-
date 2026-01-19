<?php
// Inclure le fichier de connexion à la base de données
include 'db_connect.php';

// Vérifier si la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer l'email et le mot de passe envoyés par le formulaire
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    // Vérifier si l'utilisateur est un coach
    $stmt = $pdo->prepare("SELECT * FROM coach WHERE email = ?");
    $stmt->execute([$email]);
    $coach = $stmt->fetch();

    // Si le coach existe et que le mot de passe est correct
    if ($coach && password_verify($mot_de_passe, $coach['mot_de_passe'])) {
        // Rediriger vers la page d'inscription du coach
        header('Location: inscription.html');
        exit;
    } else {
        // Vérifier si l'utilisateur est un client
        $stmt = $pdo->prepare("SELECT * FROM client WHERE email = ?");
        $stmt->execute([$email]);
        $client = $stmt->fetch();

        // Si le client existe et que le mot de passe est correct
        if ($client && password_verify($mot_de_passe, $client['mot_de_passe'])) {
            // Afficher une alerte de bienvenue et rediriger vers la page coach
            echo "<script>
                    alert('Inscription terminée avec succès  Bienvenu ');
                    window.location.href = 'coach.html';
                  </script>";
            exit;
        } else {
            // Sinon, rediriger vers la page d'erreur
            header('Location: erreur.html');
            exit;
        }
    }
}
?>
