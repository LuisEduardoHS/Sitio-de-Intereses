<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Metodo no permitido.");
}

// Validar el token CSRF

$tokenRecibido = $_POST["csrf_token"] ?? "";
$tokenGuardado = $_SESSION["csrf_token"] ?? "";

// Validar el token CSRF

if (
    !is_string($tokenRecibido) ||
    !is_string($tokenGuardado) ||
    $tokenGuardado === "" || !hash_equals($tokenGuardado, $tokenRecibido)
) {
    exit("Solicitud no valida. Token CSRF incorrecto.");
}

// Conexión a la base de datos

require_once __DIR__ . "/../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Metodo no permitido.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID de imagen no válido.");
}

// Eliminar la imagen de la base de datos

try {
    $sql = "SELECT id FROM imagenes WHERE id = :id";

    $consulta = $conexion->prepare($sql);

    $consulta->execute(["id" => $id]);

    $imagen = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$imagen) {
        exit("Imagen no encontrada.");
    }

    $sql = "DELETE FROM imagenes WHERE id = :id";

    $consulta = $conexion->prepare($sql);

    $consulta->execute(["id" => $id]);
} catch (PDOException $e) {
    error_log($e->getMessage());

    exit("Error al eliminar la imagen.");
}

header("Location: ../galeria.php");
exit;

?>