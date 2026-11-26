<?php

session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorio 11</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php include __DIR__ . "/includes/navbar.php"; ?>
    <div class="contenedor">

        <h1>Galeria de videojuegos</h1>

        <p>Registra una imagen</p>

        <div class="navegacion">
            <a href="galeria.php" class="boton">Ver galeria de imagenes</a>
        </div>

        <div class="tarjeta">
            <h2>Subir una imagen</h2>

            <form action="acciones/procesar.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>">
            
                <div class="campo">
                    <label label for="titulo">Titulo de la imagen</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>

                <div class="campo">
                    <label for="descripcion">Descripcion:</label>
                    <textarea id="descripcion" name="descripcion" required></textarea>
                </div>

                <div class="campo">
                    <label for="categoria">Categoria:</label>
                    <select id="categoria" name="categoria" required>
                        <option value="">Selecciona una categoria</option>
                        <option value="accion">Accion</option>
                        <option value="rpg">RPG</option>
                        <option value="aventura">Aventura</option>
                        <option value="estrategia">Estrategia</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="imagen">Seleccionar imagen:</label>
                    <input type="file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp" required>
                </div>

                <button type="submit">Subir imagen</button>
            </form>
        </div>

    </div>

</body>
</html>