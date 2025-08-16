<?php
session_start();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$database = "help_hub";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

// Vérifier que la méthode est POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = trim($_POST['pseudo']);
    $password = $_POST['password'];

    // Chercher l'association avec ce pseudo
    $stmt = $conn->prepare("SELECT id, pseudo, mot_de_passe, nom_association FROM associations WHERE pseudo = ?");
    $stmt->bind_param("s", $pseudo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $association = $result->fetch_assoc();

        if (password_verify($password, $association['mot_de_passe'])) {
            // Connexion réussie
            $_SESSION['association_id'] = $association['id'];
            $_SESSION['pseudo'] = $association['pseudo'];
            $_SESSION['nom_association'] = $association['nom_association'];
            $_SESSION['user_type'] = 'association';

            echo "success";
        } else {
            echo "Mot de passe incorrect";
        }
    } else {
        echo "Pseudo introuvable";
    }

    $stmt->close();
}

$conn->close();
?>


