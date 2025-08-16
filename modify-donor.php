<?php
session_start();

if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: login-donor.html");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "help_hub");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$donorId = $_SESSION['donor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $email = $_POST['email'];
    $pseudo = $_POST['pseudo'];
    $password = $_POST['mot_de_passe'];

    // Update password if provided
    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE donateurs SET nom = ?, prenom = ?, cin = ?, email = ?, pseudo = ?, mot_de_passe = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $nom, $prenom, $cin, $email, $pseudo, $password_hashed, $donorId);
    } else {
        $stmt = $conn->prepare("UPDATE donateurs SET nom = ?, prenom = ?, cin = ?, email = ?, pseudo = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nom, $prenom, $cin, $email, $pseudo, $donorId);
    }

    if ($stmt->execute()) {
        header("Location: donor-dashboard.php?update=success");
        exit();
    } else {
        echo "Erreur lors de la mise à jour: " . $stmt->error;
    }

    $stmt->close();
}

// Get current donor data
$stmt = $conn->prepare("SELECT * FROM donateurs WHERE id = ?");
$stmt->bind_param("i", $donorId);
$stmt->execute();
$result = $stmt->get_result();
$donor = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Profil Donateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2>Modifier Profil Donateur</h2>
    <form method="post">
        <div class="row g-3">
            <div class="col-md-6">
                <label>Nom:</label>
                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($donor['nom']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Prénom:</label>
                <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($donor['prenom']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>CIN:</label>
                <input type="text" name="cin" class="form-control" value="<?= htmlspecialchars($donor['cin']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($donor['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Pseudo:</label>
                <input type="text" name="pseudo" class="form-control" value="<?= htmlspecialchars($donor['pseudo']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Mot de Passe:</label>
                <input type="password" name="mot_de_passe" class="form-control">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Modifier Profil</button>
        </div>
    </form>
</div>
</body>
</html>

