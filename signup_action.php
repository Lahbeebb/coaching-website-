<?php
// Inclure le fichier de connexion à la base de données
include 'db_connect.php';

// Vérifier si la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    // Hacher le mot de passe pour la sécurité
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $type = $_POST['type'];  // Peut être 'coach' ou 'client'

    if ($type == 'coach') {
        // Vérifier et récupérer les fichiers uploadés (CV et photo)
        $cv = isset($_FILES['cv']) ? $_FILES['cv']['name'] : null;
        $photo = isset($_FILES['photo']) ? $_FILES['photo']['name'] : null;

        // Déplacer les fichiers vers le dossier 'uploads'
        if ($cv) {
            move_uploaded_file($_FILES['cv']['tmp_name'], 'uploads/' . $cv);
        }
        if ($photo) {
            move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
        }

        // Insérer les données du coach dans la base de données
        $stmt = $pdo->prepare("INSERT INTO coach (nom, prenom, email, mot_de_passe, cv, photo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $mot_de_passe, $cv, $photo]);

        // Rediriger après l'inscription
        header('Location: contact.html');
        exit;
    } else {
        // Récupérer les champs spécifiques au client
        $age = $_POST['age'];
        $message = $_POST['message'];

        // Insérer les données du client dans la base de données
        $stmt = $pdo->prepare("INSERT INTO client (nom, prenom, email, mot_de_passe, age, message) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $mot_de_passe, $age, $message]);

        // Rediriger après l'inscription
        header('Location: contact.html');
        exit;
    }
}
?>
