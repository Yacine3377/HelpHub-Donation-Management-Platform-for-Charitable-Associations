<?php
session_start();


if (!isset($_SESSION['donor_id']) || $_SESSION['user_type'] !== 'donor') {
    header("Location: login-donor.html");
    exit();
}

try {
    
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if project ID is provided
    if (!isset($_GET['project_id']) || !is_numeric($_GET['project_id'])) {
        throw new Exception("Projet invalide.");
    }

    $projectId = (int) $_GET['project_id'];
    $donorId = $_SESSION['donor_id'];

   
    $stmt = $conn->prepare("SELECT montant FROM dons WHERE donateur_id = ? AND projet_id = ?");
    $stmt->execute([$donorId, $projectId]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$donation) {
        throw new Exception("Aucun don trouvé pour ce projet.");
    }

   
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newAmount = (float) $_POST['montant'];

        // modifi el montant f table dons
        $updateStmt = $conn->prepare("UPDATE dons SET montant = ? WHERE donateur_id = ? AND projet_id = ?");
        $updateStmt->execute([$newAmount, $donorId, $projectId]);

        // modifi montant_actuel f table projets 
        $sumStmt = $conn->prepare("SELECT SUM(montant) AS total FROM dons WHERE projet_id = ?");
        $sumStmt->execute([$projectId]);
        $totalDonations = $sumStmt->fetch(PDO::FETCH_ASSOC)['total'];

        $updateProjectStmt = $conn->prepare("UPDATE projets SET montant_actuel = ? WHERE id = ?");
        $updateProjectStmt->execute([$totalDonations, $projectId]);

       
        header("Location: donor-dashboard.php");
        exit();
    }
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Don - HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #56baed;
            font-family: 'Poppins', sans-serif;
        }
        .form-container {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #4a90e2;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2>Modifier votre Don</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="montant" class="form-label">Nouveau montant du don (en DT)</label>
                <input type="number" step="0.01" class="form-control" id="montant" name="montant" value="<?= htmlspecialchars($donation['montant']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
            <a href="donor-dashboard.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
        </form>
    </div>
</div>

</body>
</html>



