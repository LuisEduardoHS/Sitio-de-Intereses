<?php

session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/config/conexion.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID de imagen no válido.");
}

$sql = "SELECT * FROM imagenes WHERE id = :id";

$consulta = $conexion->prepare($sql);

$consulta->execute(["id" => $id]);

$imagen = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$imagen) {
    exit("Imagen no encontrada.");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar imagen</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php include __DIR__ . "/includes/navbar.php"; ?>

    <div class="contenedor">
        <h1>Editar imagen</h1>

        <p>Modificar los datos de la imagen seleccionada.</p>

        <div class="tarjeta">
            <form action="acciones/actualizar.php" method="POST">
                <input type="hidden" name="id" value="<?= (int) $imagen["id"] ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>">

                <div class="campo">
                    <label for="titulo">Titulo:</label>
                    <input 
                        type="text"
                        id="titulo"
                        name="titulo"
                        maxlength="100"
                        value="<?= htmlspecialchars($imagen["titulo"], ENT_QUOTES, "UTF-8") ?>"
                        required>
                        
                </div>

                <div class="campo">
                    <label for="descripcion">Descripcion:</label>
                    <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($imagen["descripcion"], ENT_QUOTES, "UTF-8") ?></textarea>
                </div>

                <div class="campo">
                    <label for="categoria">Categoria:</label>

                    <select id="categoria" name="categoria" required>
                        <option value="accion" <?= $imagen["categoria"] === "accion" ? "selected" : "" ?>>
                            Accion
                        </option>

                        <option value="rpg" <?= $imagen["categoria"] === "rpg" ? "selected" : "" ?>>
                            RPG
                        </option>

                        <option value="aventura" <?= $imagen["categoria"] === "aventura" ? "selected" : "" ?>>
                            Aventura
                        </option>

                        <option value="estrategia" <?= $imagen["categoria"] === "estrategia" ? "selected" : "" ?>>
                            Estrategia
                        </option>
                    </select>
                </div>

                <div class="campo">
                    <label>Imagen actual:</label>

                    <img src="<?= htmlspecialchars($imagen["archivo"], ENT_QUOTES, "UTF-8") ?>" alt="Imagen actual" class="imagen-detalle">
                </div>
                
                <button type="submit" class="boton-guardar">
                    Guardar cambios
                </button>

            </form>
        </div>

        <div class="navegacion">
            <a href="galeria.php" class="boton">
                Volver a la galeria
            </a>
        </div>
    </div>
    
</body>
</html>