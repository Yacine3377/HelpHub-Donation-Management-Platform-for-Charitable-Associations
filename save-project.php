<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$conn = new mysqli("localhost", "root", "", "help_hub");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION['association_id'])) {
        die("Vous devez être connecté en tant qu'association.");
    }
    $association_id = $_SESSION['association_id'];

    $uploadDir = "uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = basename($_FILES["image"]["name"]);
    $targetFile = $uploadDir . uniqid() . "_" . $fileName;
    
    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        die("Erreur lors de l'upload de l'image");
    }

    $stmt = $conn->prepare("INSERT INTO projets 
        (association_id, titre,description, montant_goal, date_limite, image_path) 
        VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("issdss", 
        $association_id,
        $_POST['titre'],
        $_POST['description'],
        $_POST['montant'],
        $_POST['date_limite'],
        $targetFile
    );

    if ($stmt->execute()) {
        header("Location: vos-projets.php");
        exit();
    } else {
        echo "Erreur BDD: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Méthode de requête invalide";
}

$conn->close();
?>
