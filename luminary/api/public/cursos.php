<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

$sql = "SELECT id, nivel, letra, jornada, disponible
        FROM cursos
        ORDER BY FIELD(jornada, 'Mañana', 'Tarde', 'Noche'), nivel, letra";

$result = $conexion->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error al obtener cursos"]);
    exit;
}

$cursos = [];
while ($row = $result->fetch_assoc()) {
    $cursos[] = [
        "id" => (int)$row["id"],
        "nivel" => $row["nivel"],
        "letra" => $row["letra"],
        "jornada" => $row["jornada"],
        "disponible" => (int)$row["disponible"]
    ];
}

echo json_encode(["success" => true, "cursos" => $cursos]);
