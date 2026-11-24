<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Metodo no permitido.");
}

$tokenRecibido = $_POST["csrf_token"] ?? "";
$tokenGuardado = $_SESSION["csrf_token"] ?? "";

if (
    !is_string($tokenRecibido) ||
    !is_string($tokenGuardado) ||
    $tokenGuardado === "" || !hash_equals($tokenGuardado, $tokenRecibido)
) {
    exit("Solicitud no valida. Token CSRF incorrecto.");
}

require_once __DIR__ . "/../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Metodo no permitido.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$titulo = trim($_POST["titulo"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$categoria = trim($_POST["categoria"] ?? "");

if (!$id || $id < 1) {
    exit("ID de imagen no válido.");
}

if ($titulo === "" || $descripcion === "") {
    exit("Todos los campos son obligatorios.");
}

if (mb_strlen($titulo, "UTF-8") > 100) {
    exit("El título no puede superar los 100 caracteres.");
}

if (mb_strlen($descripcion, "UTF-8") > 1000) {
    exit("La descripción no puede superar los 1000 caracteres.");
}

$categoriasPermitidas = [
    "accion",
    "rpg",
    "aventura",
    "estrategia"
];

if (!in_array($categoria, $categoriasPermitidas, true)) {
    exit("Categoria no valida.");
}

try {
    $sql = "UPDATE imagenes
            SET titulo = :titulo,
                descripcion = :descripcion,
                categoria = :categoria
            WHERE id = :id";

    $consulta = $conexion->prepare($sql);

    $consulta->execute([
        "titulo" => $titulo,
        "descripcion" => $descripcion,
        "categoria" => $categoria,
        "id" => $id
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());

    exit("Error al actualizar la imagen.");
}

header("Location: ../galeria.php");
exit;

?>