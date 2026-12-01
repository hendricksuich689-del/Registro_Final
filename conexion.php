<?php
$host = getenv("DB_HOST");
$port = getenv("DB_PORT") ?: 4000;
$user = getenv("DB_USER");
$password = getenv("DB_PASS");
$database = getenv("DB_NAME");

// Inicializar conexion
$conn = mysqli_init();

// Conectar utilizando SSL para TiDB Cloud
if (!$conn->real_connect(
    $host,
    $user,
    $password,
    $database,
    (int)$port,
    null,
    MYSQLI_CLIENT_SSL
)) {
    die("Error de conexion: " . mysqli_connect_error());
}

// Configurar UTF-8
$conn->set_charset("utf8mb4");
?>
