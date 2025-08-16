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

    $stmt = $conn->prepare("
        SELECT d.id, d.montant, d.date_don, p.titre, p.id as projet_id 
        FROM dons d
        JOIN projets p ON d.projet_id = p.id
        WHERE d.donateur_id = ?
        ORDER BY d.date_don DESC
    ");
    $stmt->execute([$donorId]);
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Dons - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        table {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-modify {
            background-color: #ffc107;
            border-color: #ffc107;
        }
        .btn-modify:hover {
            background-color: #e0a800;
            border-color: #d39e00;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="donor-dashboard.php">HelpHub</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="page1.html" class="nav-link">Retour à l'accueil</a></li>
            <li class="nav-item"><a href="logout.php" class="nav-link">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <h2 class="text-center mb-4">Mes Dons</h2>

    <?php if (count($donations) > 0): ?>
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>Projet</th>
                    <th>Montant (DT)</th>
                    <th>Date du don</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donations as $don): ?>
                    <tr>
                        <td><?= htmlspecialchars($don['titre']) ?></td>
                        <td><?= number_format($don['montant'], 2) ?></td>
                        <td><?= htmlspecialchars($don['date_don']) ?></td>
                        <td>
                            <a href="modify-donation.php?project_id=<?= $don['projet_id'] ?>" class="btn btn-sm btn-modify">
                                Modifier
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center">Aucun don effectué pour le moment.</p>
    <?php endif; ?>
</div>

</body>
</html>
<?php $conn = null; ?>