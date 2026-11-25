<?php 

require_once __DIR__ . "/../vendor/autoload.php";

$directorioPrincipal = dirname(__DIR__);

$dotenv = Dotenv\Dotenv::createImmutable($directorioPrincipal);
$dotenv->load();

$host = $_ENV["DB_HOST"];
$puerto = $_ENV["DB_PORT"];
$baseDatos = $_ENV["DB_DATABASE"];
$usuario = $_ENV["DB_USERNAME"];
$password = $_ENV["DB_PASSWORD"];

try {
    $dsn = "mysql:host=$host;port=$puerto;dbname=$baseDatos;charset=utf8mb4";

    

    $conexion = new PDO(
        $dsn,
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

} catch (PDOException $error) {
    error_log("Error de conexion: " . $error->getMessage());

    http_response_code(500);
    exit("No se pudo conectar a la base de datos.");
}

?>