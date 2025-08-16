<?php
session_start();

try {
    $conn = new PDO("mysql:host=localhost;dbname=help_hub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST['donation_id'], $_POST['montant'])) {
            $donationId = (int)$_POST['donation_id'];
            $newMontant = (float)$_POST['montant'];

            $stmt = $conn->prepare("SELECT projet_id FROM dons WHERE id = ?");
            $stmt->execute([$donationId]);
            $don = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$don) {
                throw new Exception("Don introuvable.");
            }

            $projetId = $don['projet_id'];

            $stmt = $conn->prepare("UPDATE dons SET montant = ? WHERE id = ?");
            $stmt->execute([$newMontant, $donationId]);

            $stmt = $conn->prepare("SELECT SUM(montant) AS total FROM dons WHERE projet_id = ?");
            $stmt->execute([$projetId]);
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $conn->prepare("UPDATE projets SET montant_actuel = ? WHERE id = ?");
            $stmt->execute([$total, $projetId]);

            header("Location: donor-dashboard.php?success=1");
            exit();
        } else {
            throw new Exception("Données manquantes.");
        }
    } elseif (isset($_GET['donation_id'])) {
        // Display form
        $donationId = (int)$_GET['donation_id'];

        // Get current donation
        $stmt = $conn->prepare("SELECT montant FROM dons WHERE id = ?");
        $stmt->execute([$donationId]);
        $donation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$donation) {
            throw new Exception("Don introuvable.");
        }
    } else {
        throw new Exception("ID de don manquant.");
    }
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Don</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #56baed;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #4a90e2;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Modifier votre Don</h2>
    <form method="POST" action="edit-donation.php">
        <input type="hidden" name="donation_id" value="<?= htmlspecialchars($donationId) ?>">

        <div class="mb-3">
            <label for="montant" class="form-label">Nouveau Montant (DT)</label>
            <input type="number" step="0.01" class="form-control" id="montant" name="montant" value="<?= htmlspecialchars($donation['montant']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
    </form>
</div>

</body>
</html>





