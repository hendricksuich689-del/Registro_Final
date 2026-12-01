<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

function enviarCorreoBrevo($paraEmail, $paraNombre, $asunto, $htmlCuerpo, $apiKey) {
    $payload = [
        'sender' => [
            'name'  => 'Sistema de Registro',
            'email' => 'fernandocauich435@gmail.com'
        ],
        'to' => [
            [
                'email' => $paraEmail,
                'name'  => $paraNombre
            ]
        ],
        'subject'     => $asunto,
        'htmlContent' => $htmlCuerpo
    ];

    $ch = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'accept: application/json',
        'api-key: ' . $apiKey,
        'content-type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $respuesta = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return ['ok' => false, 'error' => 'Error cURL: ' . $curlError];
    }
    if ($httpCode >= 200 && $httpCode < 300) {
        return ['ok' => true, 'respuesta' => $respuesta];
    }
    return ['ok' => false, 'error' => "HTTP {$httpCode}: {$respuesta}"];
}

$input = file_get_contents('php://input');
$datos = json_decode($input, true);
$id = isset($datos['id']) ? intval($datos['id']) : 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'No se recibió un ID de usuario válido.']);
    exit;
}

$stmt = $conn->prepare("SELECT nombre, email, telefono FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($user = $resultado->fetch_assoc()) {
    $apiKey = getenv('BREVO_API_KEY');
    $html = "
        <h3>Hola, {$user['nombre']}</h3>
        <p>Te reenviamos la confirmación de tu registro en nuestro sistema.</p>
        <p><strong>Teléfono registrado:</strong> {$user['telefono']}</p>
    ";

    $resultadoEnvio = enviarCorreoBrevo(
        $user['email'],
        $user['nombre'],
        'Reenvio: Confirmacion de Registro',
        $html,
        $apiKey
    );

    if ($resultadoEnvio['ok']) {
        echo json_encode(['success' => true, 'message' => 'Correo reenviado exitosamente a ' . $user['email']]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al enviar correo: ' . $resultadoEnvio['error']]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Usuario no encontrado en la base de datos.']);
}

$stmt->close();
$conn->close();
?>
