<?php
session_start();

// Check if donor is logged in
if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: login-donor.html");
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die("Projet invalide.");
    }

    $projectId = (int) $_GET['id'];

    $stmt = $conn->prepare("
        SELECT p.titre, p.description, p.date_creation, p.date_limite, p.statut, 
               p.montant_goal, p.montant_actuel, p.image_path, a.nom_association
        FROM projets p
        JOIN associations a ON p.association_id = a.id
        WHERE p.id = ?
    ");
    $stmt->execute([$projectId]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        die("Projet non trouvé.");
    }

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du Projet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .project-img {
            max-height: 400px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        .info-block {
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="donor-dashboard.php">HelpHub</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="logout.php" class="nav-link">Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">

    <h1 class="mb-4"><?= htmlspecialchars($project['titre']) ?></h1>

    <?php if (!empty($project['image_path'])): ?>
        <img src="<?= htmlspecialchars($project['image_path']) ?>" class="project-img mb-4" alt="Image du projet">
    <?php endif; ?>

    <div class="info-block">
        <h5>Association :</h5>
        <p><?= htmlspecialchars($project['nom_association']) ?></p>
    </div>

    <div class="info-block">
        <h5>Description :</h5>
        <p><?= nl2br(htmlspecialchars($project['description'])) ?></p>
    </div>

    <div class="info-block">
        <h5>Date de création :</h5>
        <p><?= htmlspecialchars($project['date_creation']) ?></p>
    </div>

    <div class="info-block">
        <h5>Date limite :</h5>
        <p><?= htmlspecialchars($project['date_limite']) ?></p>
    </div>

    <div class="info-block">
        <h5>Statut :</h5>
        <p><?= htmlspecialchars($project['statut']) ?></p>
    </div>

    <div class="info-block">
        <h5>Objectif :</h5>
        <p><?= number_format($project['montant_goal'], 2) ?> DT</p>
    </div>

    <div class="info-block">
        <h5>Montant Collecté :</h5>
        <p><?= number_format($project['montant_actuel'], 2) ?> DT</p>
    </div>

    <div class="mt-5">
        <a href="donate.php?id=<?= $projectId ?>" class="btn btn-success btn-lg">Faire un don</a>
    </div>

</div>

</body>
</html>

<?php
$conn = null;
?>




