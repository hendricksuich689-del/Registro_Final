<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

function enviarCorreoBrevo($paraEmail, $paraNombre, $asunto, $htmlCuerpo, $apiKey) {
    $payload = [
        'sender' => [
            'name'  => 'Plataforma Escolar',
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

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'])) {
    $id = intval($data['id']);

    $stmt = $conn->prepare("SELECT id, nombre, email, telefono FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();

    if ($usuario) {
        $apiKey = getenv('BREVO_API_KEY');
        $html = "
            <h3>¡Hola, {$usuario['nombre']}!</h3>
            <p>Tus datos han sido registrados exitosamente en nuestra plataforma:</p>
            <ul>
                <li><b>Correo:</b> {$usuario['email']}</li>
                <li><b>Teléfono:</b> {$usuario['telefono']}</li>
            </ul>
            <p>¡Gracias por utilizar nuestro sistema!</p>
        ";

        $resultadoEnvio = enviarCorreoBrevo(
            $usuario['email'],
            $usuario['nombre'],
            'Datos de Registro - Plataforma Escolar',
            $html,
            $apiKey
        );

        if ($resultadoEnvio['ok']) {
            echo json_encode(["success" => true, "message" => "¡Correo enviado exitosamente al destinatario!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Error al enviar correo: {$resultadoEnvio['error']}"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Usuario no encontrado"]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "ID no válido"]);
}

$conn->close();
?>
