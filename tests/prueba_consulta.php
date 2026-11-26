<?php

require_once __DIR__ . "/../config/conexion.php";

try {

    $sql = "SELECT * FROM imagenes";

    $resultado = $conexion->query($sql);

    $imagenes = $resultado->fetchAll(PDO::FETCH_ASSOC);

    echo "<h1>Imagenes en la base de datos</h1>";

    foreach ($imagenes as $imagen) {
        echo "<p>";

        echo "ID: " . $imagen["id"] . "<br>";

        echo "Titulo: " . htmlspecialchars($imagen["titulo"]) . "<br>";

        echo "Categoria: " . htmlspecialchars($imagen["categoria"]) . "<br>";

        echo "</p>";

        echo "<hr>";
    }
} catch (PDOException $e) {
    error_log($e->getMessage());

    exit("Error al consultar la base de datos.");
}

?>