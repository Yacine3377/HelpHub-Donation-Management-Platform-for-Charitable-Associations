<?php
session_start();

// Redirection si non connecté ou mauvais type d'utilisateur
if (!isset($_SESSION['association_id']) || $_SESSION['user_type'] !== 'association') {
    header("Location: login-association.html");
    exit();
}

if (!isset($_GET['id'])) {
    echo "ID du projet manquant.";
    exit();
}

$projectId = intval($_GET['id']);
$conn = new mysqli("localhost", "root", "", "help_hub");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$success = "";
$error = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $conn->real_escape_string($_POST['titre']);
    $description = $conn->real_escape_string($_POST['description']);
    $montant_goal = floatval($_POST['montant_goal']);

    // Gérer le téléchargement de l'image si une nouvelle est fournie
    if (!empty($_FILES['image']['name'])) {
        $imagePath = "uploads/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);

        $stmt = $conn->prepare("UPDATE projets SET titre=?, description=?, montant_goal=?, image_path=? WHERE id=? AND association_id=?");
        $stmt->bind_param("ssdsii", $titre, $description, $montant_goal, $imagePath, $projectId, $_SESSION['association_id']);
    } else {
        $stmt = $conn->prepare("UPDATE projets SET titre=?, description=?, montant_goal=? WHERE id=? AND association_id=?");
        $stmt->bind_param("ssdii", $titre, $description, $montant_goal, $projectId, $_SESSION['association_id']);
    }

    if ($stmt->execute()) {
        $success = "Projet modifié avec succès.";
    } else {
        $error = "Erreur lors de la modification.";
    }

    $stmt->close();
}


$stmt = $conn->prepare("SELECT * FROM projets WHERE id = ? AND association_id = ?");
$stmt->bind_param("ii", $projectId, $_SESSION['association_id']);
$stmt->execute();
$result = $stmt->get_result();
$projet = $result->fetch_assoc();

if (!$projet) {
    echo "Projet introuvable.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Projet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Modifier le projet</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" class="form-control" id="titre" name="titre" required value="<?= htmlspecialchars($projet['titre']) ?>">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($projet['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="montant_goal" class="form-label">Montant Objectif (DT)</label>
            <input type="number" class="form-control" id="montant_goal" name="montant_goal" step="0.01" required value="<?= $projet['montant_goal'] ?>">
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image du projet (laisser vide pour conserver l'actuelle)</label>
            <input type="file" class="form-control" id="image" name="image">
            <img src="<?= htmlspecialchars($projet['image_path']) ?>" alt="Image actuelle" class="img-thumbnail mt-2" width="200">
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="vos-projets.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>

<?php $conn->close(); ?>
