<?php
session_start();

if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: login-donor.html");
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $donorId = $_SESSION['donor_id'];
    $stmt = $conn->prepare("SELECT prenom FROM donateurs WHERE id = ?");
    $stmt->execute([$donorId]);
    $donor = $stmt->fetch(PDO::FETCH_ASSOC);

    // ✅ Update status of completed projects
    $conn->exec("UPDATE projets SET statut = 'complet' WHERE montant_actuel >= montant_goal AND statut = 'actif'");

    $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

    $query = "
        SELECT p.*, a.nom_association
        FROM projets p
        JOIN associations a ON p.association_id = a.id
        WHERE p.statut = 'actif' AND p.date_limite >= CURDATE()
    ";

    if (!empty($searchTerm)) {
        $query .= " AND p.description LIKE :search";
    }

    $query .= " ORDER BY p.date_creation DESC";
    $projectsStmt = $conn->prepare($query);

    if (!empty($searchTerm)) {
        $projectsStmt->bindValue(':search', '%' . $searchTerm . '%');
    }

    $projectsStmt->execute();
    $projects = $projectsStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Donateur - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins');

        html, body {
            background-color: #56baed;
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .navbar {
            background-color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #56baed !important;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .navbar-nav li {
            margin-left: 20px;
        }

        .navbar-nav a {
            color: #333;
            font-weight: 500;
        }

        .navbar-nav a:hover {
            color: #56baed;
        }

        .dashboard-section {
            margin-top: 40px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
        }

        .project-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            border-radius: 12px;
            overflow: hidden;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .progress {
            height: 8px;
            border-radius: 5px;
        }

        .project-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .btn-primary {
            background-color: #56baed;
            border: none;
        }

        .btn-primary:hover {
            background-color: #39ace7;
        }

        .search-bar {
            margin-bottom: 2rem;
        }

        h2, .card-title {
            color: #0d0d0d;
            font-weight: 600;
        }

        .card-text, .text-muted {
            color: #555;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
        <a class="navbar-brand" href="page1.html">HelpHub</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="mes-dons.php" class="nav-link">Mes dons</a></li>
                <li class="nav-item"><a href="modify-donor.php" class="nav-link">Modifier Profil</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2 class="text-center mb-4">Bienvenue, <?= htmlspecialchars($donor['prenom']) ?> !</h2>

    <form method="GET" class="search-bar">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Rechercher par mot-clé..." value="<?= htmlspecialchars($searchTerm) ?>">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
    </form>

    <div class="row g-4">
        <?php if (count($projects) > 0): ?>
            <?php foreach ($projects as $project): 
                $progress = ($project['montant_actuel'] / $project['montant_goal']) * 100;
            ?>
                <div class="col-md-4">
                    <div class="card h-100 project-card">
                        <img src="<?= htmlspecialchars($project['image_path']) ?>" class="card-img-top project-img" alt="Projet Image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($project['titre']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars(substr($project['description'], 0, 100)) ?>...</p>
                            <p class="text-muted">Par <strong><?= htmlspecialchars($project['nom_association']) ?></strong></p>
                            <div class="progress mb-2">
                                <div class="progress-bar" style="width: <?= min(100, $progress) ?>%"></div>
                            </div>
                            <p class="small mb-2">
                                <strong><?= number_format($project['montant_actuel'], 2) ?>DT</strong> / <?= number_format($project['montant_goal'], 2) ?> DT
                            </p>
                            <a href="project-details.php?id=<?= $project['id'] ?>" class="btn btn-primary mt-auto w-100">Voir détails & Donner</a>
                        

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center">Aucun projet ne correspond à votre recherche.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php $conn = null; ?>



