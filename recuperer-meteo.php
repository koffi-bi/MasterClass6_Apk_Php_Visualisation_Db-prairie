<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "meteo_db");

$result = $conn->query("SELECT * FROM meteo ORDER BY date_enregistrement DESC LIMIT 10");

$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>