<?php

session_start([
    'cookie_lifetime' => 86400,
    'cookie_secure'   => true,
    'cookie_httponly' => true,
    'use_strict_mode' => true
]);


$conn = new mysqli('localhost', 'root', '', 'help_hub');
if ($conn->connect_error) {
    die("Database connection failed");
}

// verifi ken el method request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

// te5o le infos
$pseudo = trim($_POST['pseudo']);
$password = $_POST['password'];

if (empty($pseudo) || empty($password)) {
    die("Pseudo and password are required");
}

// verifi les donnees ta3 el doneur
$stmt = $conn->prepare("SELECT id FROM donateurs WHERE pseudo = ? AND mot_de_passe = ?");
$stmt->bind_param("ss", $pseudo, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $donor = $result->fetch_assoc();
    $_SESSION['donor_id'] = $donor['id'];
    $_SESSION['user_type'] = 'donor';
    
    // REDIRECT LEL DASHBOARD
    header("Location: donor-dashboard.php");
    exit();
} else {
    die("Invalid credentials");
}
?>