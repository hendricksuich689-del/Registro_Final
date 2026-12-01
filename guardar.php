<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

// Importar clases de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// Leer el cuerpo de la petición JSON
$input = file_get_contents('php://input');
$datos = json_decode($input, true);

if (!$datos) {
    echo json_encode(['success' => false, 'message' => 'JSON no válido o vacío recibido']);
    exit;
}

$nombre = $datos['nombre'] ?? '';
// Capturamos tanto 'email' (que envía el JS) como 'correo' por seguridad
$correo = $datos['email'] ?? $datos['correo'] ?? '';
$telefono = $datos['telefono'] ?? '';

// Insertar en la base de datos usando la columna 'email'
$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, telefono) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $telefono);

if ($stmt->execute()) {
    $mensajeCorreo = '';

    // Enviar correo electrónico mediante PHPMailer + Gmail SMTP
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        $mail->Username   = 'fernandocauich435@gmail.com';
        $mail->Password   = 'yhjc wrfz bqkk iioi';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('fernandocauich435@gmail.com', 'Sistema de Registro');
        $mail->addAddress($correo, $nombre);

        $mail->isHTML(true);
        $mail->Subject = '¡Bienvenido! Confirmación de Registro';
        $mail->Body    = "
            <h2>Hola, {$nombre}!</h2>
            <p>Gracias por registrarte en nuestro sistema web.</p>
            <p><strong>Tus datos registrados son:</strong></p>
            <ul>
                <li><strong>Correo:</strong> {$correo}</li>
                <li><strong>Teléfono:</strong> {$telefono}</li>
            </ul>
            <br>
            <p>Saludos cordiales.</p>
        ";
        $mail->AltBody = "Hola {$nombre},\n\nGracias por registrarte en nuestro sistema web.\nCorreo: {$correo}\nTeléfono: {$telefono}";

        $mail->send();
        $mensajeCorreo = '¡Registro guardado y correo de confirmación enviado exitosamente!';
    } catch (Exception $e) {
        $mensajeCorreo = "Registro guardado en BD, pero falló el envío del correo: {$mail->ErrorInfo}";
    }

    echo json_encode([
        'success' => true,
        'message' => $mensajeCorreo
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Error al guardar en la base de datos: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
