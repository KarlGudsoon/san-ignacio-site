<?php
require_once __DIR__ . '/../../middlewares/auth_admin2.php';
require_once __DIR__ . "/../../config/db.php";
header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit;
}

$id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
$disponibleRaw = $_POST["disponible"] ?? null;

if ($id <= 0) {
    echo json_encode(["success" => false, "message" => "Curso no válido"]);
    exit;
}

if ($disponibleRaw !== "0" && $disponibleRaw !== "1" && $disponibleRaw !== 0 && $disponibleRaw !== 1) {
    echo json_encode(["success" => false, "message" => "Valor de disponibilidad no válido"]);
    exit;
}

$disponible = (int)$disponibleRaw;

$stmt = $conexion->prepare("UPDATE cursos SET disponible = ? WHERE id = ?");
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Error al preparar la consulta"]);
    exit;
}

$stmt->bind_param("ii", $disponible, $id);

if (!$stmt->execute()) {
    echo json_encode(["success" => false, "message" => "Error al actualizar disponibilidad"]);
    $stmt->close();
    exit;
}

if ($stmt->affected_rows === 0) {
    $check = $conexion->prepare("SELECT id FROM cursos WHERE id = ? LIMIT 1");
    $check->bind_param("i", $id);
    $check->execute();
    $existe = $check->get_result()->num_rows > 0;
    $check->close();

    if (!$existe) {
        echo json_encode(["success" => false, "message" => "Curso no encontrado"]);
        $stmt->close();
        exit;
    }
}

$stmt->close();

echo json_encode([
    "success" => true,
    "message" => $disponible === 0 ? "Curso desactivado" : "Curso activado",
    "disponible" => $disponible
]);
