<?php
session_start();

if (!isset($_SESSION['association_id']) || $_SESSION['user_type'] !== 'association') {
    header("Location: login-ass.html");
    exit();
}


$conn = new mysqli("localhost", "root", "", "help_hub");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$associationId = $_SESSION['association_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $email = $_POST['email'];
    $pseudo = $_POST['pseudo'];
    $nom_association = $_POST['nom_association'];
    $adresse_association = $_POST['adresse_association'];
    $id_fiscal = $_POST['id_fiscal'];
    $password = $_POST['mot_de_passe'];

    // modifier logo 
    $logo_path = $_POST['current_logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = basename($_FILES['logo']['name']);
        $logo_path = $uploadDir . time() . "_" . $filename;
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo_path);
    }

    // Update password
    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE associations SET nom = ?, prenom = ?, cin = ?, email = ?, pseudo = ?, mot_de_passe = ?, nom_association = ?, adresse_association = ?, identifiant_fiscal = ?, logo_path = ? WHERE id = ?");
        $stmt->bind_param("ssssssssssi", $nom, $prenom, $cin, $email, $pseudo, $password_hashed, $nom_association, $adresse_association, $id_fiscal, $logo_path, $associationId);
    } else {
        $stmt = $conn->prepare("UPDATE associations SET nom = ?, prenom = ?, cin = ?, email = ?, pseudo = ?, nom_association = ?, adresse_association = ?, identifiant_fiscal = ?, logo_path = ? WHERE id = ?");
        $stmt->bind_param("sssssssssi", $nom, $prenom, $cin, $email, $pseudo, $nom_association, $adresse_association, $id_fiscal, $logo_path, $associationId);
    }

    if ($stmt->execute()) {
        header("Location: association-dashboard.php?update=success");
        exit();
    } else {
        echo "Erreur lors de la mise à jour: " . $stmt->error;
    }

    $stmt->close();
}

// Get current association data
$stmt = $conn->prepare("SELECT * FROM associations WHERE id = ?");
$stmt->bind_param("i", $associationId);
$stmt->execute();
$result = $stmt->get_result();
$assoc = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Profil Association</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2>Modifier Profil Association</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-6">
                <label>Nom:</label>
                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($assoc['nom']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Prénom:</label>
                <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($assoc['prenom']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>CIN:</label>
                <input type="text" name="cin" class="form-control" value="<?= htmlspecialchars($assoc['cin']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($assoc['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Pseudo:</label>
                <input type="text" name="pseudo" class="form-control" value="<?= htmlspecialchars($assoc['pseudo']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Mot de Passe (laisser vide pour garder le même):</label>
                <input type="password" name="mot_de_passe" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Nom de l'Association:</label>
                <input type="text" name="nom_association" class="form-control" value="<?= htmlspecialchars($assoc['nom_association']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Adresse de l'Association:</label>
                <input type="text" name="adresse_association" class="form-control" value="<?= htmlspecialchars($assoc['adresse_association']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Identifiant Fiscal:</label>
                <input type="text" name="id_fiscal" class="form-control" value="<?= htmlspecialchars($assoc['identifiant_fiscal']) ?>" required>
            </div>
            <div class="col-md-6">
                <label>Logo Actuel:</label><br>
                <img src="<?= htmlspecialchars($assoc['logo_path']) ?>" alt="Logo actuel" width="100">
            </div>
            <div class="col-md-6">
                <label>Changer Logo:</label>
                <input type="file" name="logo" class="form-control">
            </div>
        </div>
        <input type="hidden" name="current_logo" value="<?= htmlspecialchars($assoc['logo_path']) ?>">
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Modifier Profil</button>
        </div>
    </form>
</div>
</body>
</html>


