<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$database = "help_hub";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $email = $_POST['email'];
    $pseudo = $_POST['pseudo'];
    $mot_de_passe = $_POST['password'];
    
    // hne bch t7ot les données eli ktebthom f les collones ta3 el tableau fil bd
    $sql = "INSERT INTO donateurs (nom, prenom, cin, email, pseudo, mot_de_passe)
            VALUES (?, ?, ?, ?, ?, ?)"; // placeholders

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        
        $stmt->bind_param("ssssss", $nom, $prenom, $cin, $email, $pseudo, $mot_de_passe);

        if ($stmt->execute()) {
            echo "success";
        } else {
            error_log("SQL Error: " . $stmt->error);
            echo "Erreur SQL : " . $stmt->error;
        }

        $stmt->close();
    } else { 
        error_log("Prepare failed: " . $conn->error);
        echo "Erreur Préparation : " . $conn->error;
    }

    $conn->close();
} else {
    echo "Méthode non autorisée";
}
?>
