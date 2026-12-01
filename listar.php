<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$resultado = $conn->query("SELECT id, nombre, email, telefono FROM usuarios ORDER BY id DESC");
$usuarios = [];

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $usuarios[] = $fila;
    }
}

echo json_encode($usuarios);
$conn->close();
?>
