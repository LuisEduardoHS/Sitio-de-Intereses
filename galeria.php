<?php

session_start();

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . "/config/conexion.php";

// --- CONEXION A LA BASE DE DATOS ---

try {

    $sql = "SELECT * FROM imagenes";

    $resultado = $conexion->query($sql);

    $imagenes = $resultado->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());

    exit("Error al consultar la base de datos.");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria de VideoJuegos</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php include __DIR__ . "/includes/navbar.php"; ?>

    <div class="contenedor">

        <h1>Galeria de VideoJuegos</h1>

        <p>Imagenes registradas en la base de datos</p>

        <div class="navegacion">
            <a href="registrar_imagen.php" class="boton">Registrar nueva imagen</a>
        </div>

        <div class="tarjeta">

            <h2>Imagenes registradas</h2>

            <?php if (count($imagenes) > 0): ?>

                <div class="tabla-contenedor">

                    <table border="1" cellpadding="10">

                        <tr>
                            <th>ID</th>
                            <th>Titulo</th>
                            <th>Descripcion</th>
                            <th>Categoria</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>

                        <?php foreach ($imagenes as $imagen): ?>
                            <tr>
                                <td>
                                    <?= (int) $imagen['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($imagen['titulo'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($imagen['descripcion'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($imagen['categoria'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <img src="<?= htmlspecialchars($imagen['archivo'], ENT_QUOTES, 'UTF-8') ?>"
                                        width="100"
                                        alt="Imagen del juego">
                                </td>

                                <td>
                                    <a href="editar.php?id=<?= (int) $imagen["id"] ?>" class="boton">Editar</a>

                                    <form action="acciones/eliminar.php" method="POST" class="form-eliminar" onsubmit="return confirm('¿Deseas eliminar esta imagen?')">
                                        <input type="hidden" name="id" value="<?= (int) $imagen["id"] ?>">

                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>">

                                        <button type="submit" class="boton-eliminar">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <?php endforeach; ?>

                    </table>
                    
                </div>
                
            <?php else: ?>
                
                <p>No hay imagenes registradas en la base de datos.</p>

            <?php endif; ?>

        </div>
    </div>

</body>
</html>