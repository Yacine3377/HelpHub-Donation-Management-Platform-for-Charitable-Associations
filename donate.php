<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();


if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: login-donor.html");
    exit();
}


try {
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception("ID de projet invalide !");
    }

    $projectId = (int)$_GET['id'];

   
    $stmt = $conn->prepare("SELECT titre, montant_goal, montant_actuel FROM projets WHERE id = ?");
    $stmt->execute([$projectId]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$project) {
        throw new Exception("Projet introuvable !");
    }

    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $montant = floatval($_POST['montant']);
        $payment_method = $_POST['payment_method'] ?? '';

        if ($montant <= 0) {
            throw new Exception("Montant invalide !");
        }

        
        $insertDon = $conn->prepare("INSERT INTO dons (donateur_id, projet_id, montant) VALUES (?, ?, ?)");
        $insertDon->execute([$_SESSION['donor_id'], $projectId, $montant]);

        
        $updateProject = $conn->prepare("UPDATE projets SET montant_actuel = montant_actuel + ? WHERE id = ?");
        $updateProject->execute([$montant, $projectId]);

        
        header("Location: donor-dashboard.php");
        exit();
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Faire un Don - <?= htmlspecialchars($project['titre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .donation-form {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="donation-form">
        <h2 class="text-center mb-4">Faire un Don à <br><strong><?= htmlspecialchars($project['titre']) ?></strong></h2>

        <form method="POST">
            <div class="mb-3">
                <label for="montant" class="form-label">Montant du Don (en DH):</label>
                <input type="number" step="0.01" name="montant" id="montant" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="payment_method" class="form-label">Méthode de Paiement :</label>
                <select name="payment_method" id="payment_method" class="form-select" required>
                    <option value="Credit Card">Carte Bancaire</option>
                    <option value="Cash">Espèces</option>
                    <option value="Bank Transfer">Virement Bancaire</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Faire un Don</button>
        </form>
    </div>
</div>

</body>
</html>


