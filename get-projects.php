<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "help_hub");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM projets");
$projects = [];

while($row = $result->fetch_assoc()) {
    $projects[] = $row;
}

echo json_encode($projects);
$conn->close();
?>