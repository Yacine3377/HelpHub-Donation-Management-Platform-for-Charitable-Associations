<?php
session_start();


$conn = new mysqli("localhost", "root", "", "help_hub");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['association_id']) || $_SESSION['user_type'] !== 'association') {
    $conn->close();
    header("Location: login-ass.html");
    exit();
}


$associationId = $_SESSION['association_id'];
$stmt = $conn->prepare("SELECT nom_association FROM associations WHERE id = ?");
if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $associationId);
$stmt->execute();
$result = $stmt->get_result();
$association = $result->fetch_assoc();
$stmt->close();

if (!$association) {
    session_destroy();
    $conn->close();
    header("Location: login-ass.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - HelpHub</title>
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


.dashboard-card, .project-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  height: 100%;
  border-radius: 12px;
  overflow: hidden;
}

.dashboard-card:hover, .project-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.card-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  color: #56baed;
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

.btn-primary, .btn-success, .btn-warning {
  background-color: #56baed;
  border: none;
}

.btn-primary:hover, .btn-success:hover, .btn-warning:hover {
  background-color: #39ace7;
}


h1, h2, h3, .card-title {
  color: #0d0d0d;
  font-weight: 600;
}

.lead, .text-muted, .card-text {
  color: #555;
}
</style>

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="page1.html">HelpHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="association-dashboard.php">Tableau de Bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="vos-projets.php">Vos Projets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="create-project.html">Créer Projet</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="navbar-text me-3">
                        <i class="bi bi-building"></i> <?= htmlspecialchars($association['nom_association']) ?>
                    </span>
                    <a href="login-ass.html" class="btn btn-outline-light">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </a>
                    <a href="modify-ass.php" class="btn btn-outline-warning ms-2">
    <i class="bi bi-pencil-square"></i> Modifier Profil
</a>

                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Projet créé avec succès!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col">
                <h1 class="display-5">Bienvenue, <?= htmlspecialchars($association['nom_association']) ?></h1>
                <p class="lead">Gérez vos projets et collectez des dons</p>
            </div>
        </div>

        <div class="row g-4 mb-5">
          
            <div class="col-md-4">
                <div class="card dashboard-card text-center p-4">
                    <div class="card-icon">
                        <i class="bi bi-folder"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Projets Actifs</h5>
                         <p>deposez votre projet ici</p>
                        <a href="vos-projets.php" class="btn btn-primary">Voir Projets</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card dashboard-card text-center p-4">
                    <div class="card-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Dons Totaux</h5>
                        <?php
                        $stmt = $conn->prepare("SELECT COALESCE(SUM(montant_actuel), 0) as total FROM projets WHERE association_id = ?");
                        if ($stmt) {
                            $stmt->bind_param("i", $associationId);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $totalDonations = $result->fetch_assoc()['total'];
                            $stmt->close();
                        } else {
                            $totalDonations = 0;
                        }
                        ?>
                        <p class="display-6"><?= number_format($totalDonations, 2) ?> DH</p>
                        
                    </div>
                </div>
            </div>

            
            <div class="col-md-4">
                <div class="card dashboard-card text-center p-4">
                    <div class="card-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Nouveau Projet</h5>
                        <p class="card-text">Lancez une nouvelle campagne de collecte</p>
                        <a href="create-project.html" class="btn btn-warning">Créer Projet</a>
                    </div>
                </div>
            </div>
        </div>

<div class="col-md-4">
    <div class="card dashboard-card text-center p-4">
        <div class="card-icon">
            <i class="bi bi-people-fill"></i>
        </div>
        <div class="card-body">
            <h5 class="card-title">Vos Donateurs</h5>
            <p class="card-text">Consultez la liste des donateurs ayant soutenu vos campagnes</p>
            <a href="donateurs-par-association.php" class="btn btn-info">Voir Donateurs</a>
        </div>
    </div>
</div>

       
        
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
$conn->close();
?>