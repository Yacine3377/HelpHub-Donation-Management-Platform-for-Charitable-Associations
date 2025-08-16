<?php
session_start();

if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: login-donor.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $donateurId = $_SESSION['donor_id'];
        $projetId = (int) $_POST['project_id'];
        $montant = (float) $_POST['montant'];

        if ($montant <= 0) {
            die("Montant invalide.");
        }

        $stmt = $conn->prepare("
            INSERT INTO dons (donateur_id, projet_id, montant)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$donateurId, $projetId, $montant]);

        $update = $conn->prepare("
            UPDATE projets
            SET montant_actuel = montant_actuel + ?
            WHERE id = ?
        ");
        $update->execute([$montant, $projetId]);

        header("Location: donor-dashboard.php?don=success");
        exit();

    } catch (PDOException $e) {
        die("Erreur don: " . $e->getMessage());
    }
} else {
    die("Méthode non autorisée.");
}
?>
