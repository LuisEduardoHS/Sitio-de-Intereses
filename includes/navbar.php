<?php
$paginaActual = basename($_SERVER["SCRIPT_NAME"]);
?>

<header class="site-header">
    <nav class="navbar" aria-label="Navegacion principal">
        <a href="index.php" class="navbar-logo">
            <span>Sitio de Intereses</span>
        </a>

        <div class="navbar-links">
            <a href="index.php" class="<?= $paginaActual === "index.php" ? "active" : "" ?>">
                Inicio
            </a>

            <a href="galeria.php">
                Galeria
            </a>

            <a href="catalogo.php" class="<?= $paginaActual === "catalogo.php" ? "active" : "" ?>">
                Catalogo
            </a>

            <a href="iniciar_sesion.php">
                Ingresar
            </a>
        </div>
    </nav>
</header>