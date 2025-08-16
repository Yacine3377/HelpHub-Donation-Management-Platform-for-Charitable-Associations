<?php
// connection a la base de donnée 
$servername = "localhost";
$username = "root";
$password = "";
$database = "help_hub";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
// verify if the method is POST and then collects data (Retrieves form data from POST variables)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cin = $_POST['cin'];
    $email = $_POST['email'];
    $pseudo = $_POST['pseudo'];
    $mot_de_passe = password_hash($_POST['password'], PASSWORD_DEFAULT); // password hush ta3 secured password
    $nom_association = $_POST['nom_association'];
    $adresse_association = $_POST['adresse_association'];
    $id_fiscal = $_POST['id_fiscal'];

    // logo :
    $logo_path = "";
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $dossier = "uploads/"; // les logo bch yetsajlo f dossier hedha
        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true); // 0777 ya3ni full access (user , groupe , others )
        }
        $filename = basename($_FILES['logo']['name']);
        $logo_path = $dossier . time() . "_" . $filename;
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo_path);
    }

    $sql = "INSERT INTO associations (nom, prenom, cin, email, pseudo, mot_de_passe, nom_association, adresse_association, identifiant_fiscal, logo_path)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"; // place holders lel security

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssssssss", $nom, $prenom, $cin, $email, $pseudo, $mot_de_passe, $nom_association, $adresse_association, $id_fiscal, $logo_path); // ssssssssss = 10 strings format

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Erreur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Erreur SQL : " . $conn->error;
    }

    $conn->close();
}
?>

