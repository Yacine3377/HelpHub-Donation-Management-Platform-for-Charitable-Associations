<?php
session_start();
require 'db-connect.php';

// Check if user is logged in (donor or association)
if (!isset($_SESSION['user_type'])) {
    header("Location: login-donor.html");
    exit();
}

// Get search query if exists
$search = $_GET['search'] ?? '';
$whereClause = "WHERE statut = 'actif'";
$params = [];
$types = '';

if (!empty($search)) {
    $whereClause .= " AND (titre LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params = [$searchTerm, $searchTerm];
    $types = 'ss';
}

// Get projects
$stmt = $conn->prepare("SELECT * FROM projets $whereClause ORDER BY date_creation DESC");
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$projects = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .project-card { transition: transform 0.3s; }
        .project-card:hover { transform: translateY(-5px); }
        .project-img { height: 200px; object-fit: cover; }
    </style>
</head>
<body>
    <?php include($_SESSION['user_type'] === 'donor' ? 'navbar-donor.php' : 'navbar-association.php'); ?>
    
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-md-6">
                <h1>Projets Actifs</h1>
            </div>
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher des projets..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-primary ms-2">Rechercher</button>
                </form>
            </div>
        </div>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php while($project = $projects->fetch_assoc()): 
                $progress = ($project['montant_actuel'] / $project['montant_goal']) * 100;
            ?>
            <div class="col">
                <div class="card h-100 project-card">
                    <img src="<?= htmlspecialchars($project['image_path']) ?>" class="card-img-top project-img">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($project['titre']) ?></h5>
                        <p class="card-text"><?= substr(htmlspecialchars($project['description']), 0, 100) ?>...</p>
                        <div class="progress mb-2">
                            <div class="progress-bar" style="width: <?= $progress ?>%"></div>
                        </div>
                        <p class="small"><?= number_format($project['montant_actuel'], 2) ?> DH / <?= number_format($project['montant_goal'], 2) ?> DH</p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="project-details.php?id=<?= $project['id'] ?>" class="btn btn-primary w-100">Voir Détails</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>