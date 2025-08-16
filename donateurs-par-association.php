<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['association_id']) || $_SESSION['user_type'] !== 'association') {
    header("Location: login-ass.html");
    exit();
}

$associationId = $_SESSION['association_id'];

try {
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("
        SELECT d.nom, d.prenom, d.email, p.titre AS projet, dn.montant, dn.date_don
        FROM dons dn
        JOIN donateurs d ON dn.donateur_id = d.id
        JOIN projets p ON dn.projet_id = p.id
        WHERE p.association_id = ?
        ORDER BY dn.date_don DESC
    ");
    $stmt->execute([$associationId]);
    $donateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Donateurs - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Liste des Donateurs</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Projet</th>
                <th>Montant</th>
                <th>Date du don</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($donateurs as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['nom']) ?></td>
                    <td><?= htmlspecialchars($d['prenom']) ?></td>
                    <td><?= htmlspecialchars($d['email']) ?></td>
                    <td><?= htmlspecialchars($d['projet']) ?></td>
                    <td><?= number_format($d['montant'], 2) ?> DT</td>
                    <td><?= htmlspecialchars($d['date_don']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
