<?php
header("Content-Type: application/json");

// Connexion à la base
$conn = new mysqli("localhost", "root", "", "meteo_db");

// Vérifier connexion
if ($conn->connect_error) {
    die(json_encode(["error" => "Connexion échouée"]));
}

// Récupérer données JSON
$data = json_decode(file_get_contents("php://input"), true);

$pays = $conn->real_escape_string($data['pays']);
$ville = $conn->real_escape_string($data['ville']);
$temperature = $data['temperature'];
$condition = $conn->real_escape_string($data['description']);
$humidite = $data['humidite'];
$vent = $data['vent'] ?? 0;

// Requête SQL
$sql = "INSERT INTO meteo (pays, ville, temperature, condition_meteo, humidite, vent)
        VALUES ('$pays', '$ville', $temperature, '$condition', $humidite, $vent)";

if ($conn->query($sql)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}

$conn->close();
?>