<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    $conn = new mysqli("localhost", "root", "", "help_hub");

    if ($conn->connect_error) {
        die("Erreur connexion: " . $conn->connect_error);
    }

    $sql = "DELETE FROM projets WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: vos-projets.php");
        exit();
    } else {
        echo "Erreur lors de la suppression.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Requête invalide.";
}
?>

