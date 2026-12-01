<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$input = file_get_contents('php://input');
$datos = json_decode($input, true);

$id = intval($datos['id'] ?? 0);
$nombre = trim($datos['nombre'] ?? '');
$email = trim($datos['email'] ?? '');
$telefono = trim($datos['telefono'] ?? '');

if ($id <= 0 || empty($nombre) || empty($email) || empty($telefono)) {
    echo json_encode(['success' => false, 'message' => 'Por favor completa todos los campos requeridos.']);
    exit;
}

$stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ? WHERE id = ?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Registro actualizado correctamente.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
