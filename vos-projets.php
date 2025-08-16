<?php
session_start();

if (!isset($_SESSION['association_id']) || $_SESSION['user_type'] !== 'association') {
    header("Location: login-association.html");
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $associationId = $_SESSION['association_id'];

    $conn->exec("UPDATE projets SET statut = 'complet' WHERE montant_actuel >= montant_goal AND statut = 'actif'");

    $stmt = $conn->prepare("SELECT * FROM projets WHERE association_id = ? AND statut = 'actif' ORDER BY date_creation DESC");
    $stmt->execute([$associationId]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vos Projets - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f8ff;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        .card {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .card-title {
            font-weight: 600;
        }

        .progress {
            height: 10px;
            background-color: #e0e0e0;
        }

        .progress-bar {
            background-color: #56baed;
        }

        .btn-edit {
            background-color: #56baed;
            color: white;
        }

        .btn-edit:hover {
            background-color: #39ace7;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4">Vos projets actifs</h2>

    <div class="row g-4">
        <?php if (count($projects) > 0): ?>
            <?php foreach ($projects as $project): 
                $progress = ($project['montant_actuel'] / $project['montant_goal']) * 100;
            ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="<?= htmlspecialchars($project['image_path']) ?>" class="card-img-top" style="height:200px; object-fit:cover;" alt="Image projet">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($project['titre']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($project['description'], 0, 100)) ?>...</p>
                            <div class="progress mb-2">
                                <div class="progress-bar" style="width: <?= min(100, $progress) ?>%"></div>
                            </div>
                            <p class="small">
                                <strong><?= number_format($project['montant_actuel'], 2) ?> DT</strong> / <?= number_format($project['montant_goal'], 2) ?> DT
                            </p>
                            <a href="modifier-projet.php?id=<?= $project['id'] ?>" class="btn btn-edit mt-auto">Modifier</a>
                            <form action="delete-project.php" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');" class="mt-2">
    <input type="hidden" name="id" value="<?= $project['id'] ?>">
    <button type="submit" class="btn btn-danger">Supprimer</button>
</form>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">Aucun projet actif pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php $conn = null; ?>


