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
    exit("Debes enviar el formulario primero.");
}

// Recibir los datos del formulario

$titulo = $_POST["titulo"] ?? "";
$descripcion = $_POST["descripcion"] ?? "";
$categoria = $_POST["categoria"] ?? "";

// Validar los datos recibidos

$categoriasPermitidas = [ "accion", "rpg", "aventura", "estrategia" ];

if ($titulo === "" || $descripcion === "" || !in_array($categoria, $categoriasPermitidas, true)) {
    exit("Los datos del formulario son invalidos.");
}

if (mb_strlen($titulo, "UTF-8") > 100) {
    exit("El titulo no puede tener mas de 100 caracteres.");
}

if (!isset($_FILES["imagen"])) {
    exit("No se recibio ninguna imagen.");
}

$imagen = $_FILES["imagen"];

if ($imagen["error"] !== UPLOAD_ERR_OK) {
    exit("Ocurrio un error al subir la imagen.");
}

$tamanoMaximo = 2 * 1024 * 1024;

if ($imagen["size"] <= 0 || $imagen["size"] > $tamanoMaximo) {
    exit("La imagen debe pesar mas de 0 y maximo 2 MB");
}

if (!is_uploaded_file($imagen["tmp_name"])) {
    exit("El archivo recibido no es valido.");
}

$informacion = @getimagesize($imagen["tmp_name"]);

if ($informacion === false) {
    exit("El archivo no contiene una imagen valida.");
}

$tiposPermitidos = [
    "image/jpeg",
    "image/png",
    "image/webp"
];

$finfo = new finfo(FILEINFO_MIME_TYPE);
$tipoMime = $finfo->file($imagen["tmp_name"]);

if (!in_array($tipoMime, $tiposPermitidos, true) || $informacion["mime"] !== $tipoMime) {
    exit("Solo se permiten imagenes JPG, PNG y WebP.");
}

$carpeta = __DIR__ . "/../assets/img/uploads/" . $categoria;

if (!is_dir($carpeta)) {
    if (!mkdir($carpeta, 0755, true) && !is_dir($carpeta)) {
        exit("No fue posible crear la carpeta");
    }
}

$extensiones = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

$extension = $extensiones[$tipoMime];

$nombreUnico = bin2hex(random_bytes(16)) . "." . $extension;

$rutaDestino = $carpeta . "/" . $nombreUnico;

$rutaRelativa = "assets/img/uploads/" . $categoria . "/" . $nombreUnico;

if (!move_uploaded_file($imagen["tmp_name"], $rutaDestino)) {
    exit("Ocurrio un error al guardar la iamgen.");
}

// Guardar la informacion en MySQL

try {

    $sql = "INSERT INTO imagenes
            (titulo, descripcion, categoria, archivo)
            VALUES (:titulo, :descripcion, :categoria, :archivo)";

    $consulta = $conexion->prepare($sql);

    $consulta->execute([
        ":titulo" => $titulo,
        ":descripcion" => $descripcion,
        ":categoria" => $categoria,
        ":archivo" => $rutaRelativa
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    if (file_exists($rutaDestino)) {
        unlink($rutaDestino);
    }

    exit("Error al guardar la informacion en la base de datos.");
}

// Mostrar la informacion de la imagen guardada

echo '
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imagen Registrada</title>
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

    <div class="contenedor">
        <h1>Registro de imagen</h1>

        <div class="tarjeta">
            <div class="mensaje">
                Imagen registrada correctamente en la base de datos.
            </div>';

echo "<h2>" . htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") . "</h2>";

echo "<img class='imagen-detalle' src='../" . htmlspecialchars($rutaRelativa, ENT_QUOTES, "UTF-8") . "' alt='" . htmlspecialchars($titulo, ENT_QUOTES, "UTF-8") . "'>";

echo "<p>Descripcion: " . htmlspecialchars($descripcion, ENT_QUOTES, "UTF-8") . "</p>";

echo "<p>Categoria: " . htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") . "</p>";

echo '</div>

    <div class="navegacion">
        <a href="../registrar_imagen.php" class="boton">Registrar otra imagen</a>
        <a href="../galeria.php" class="boton">Ver galeria de imagenes</a>
    </div>
    
    </div>
    
</body>
</html>';

?>