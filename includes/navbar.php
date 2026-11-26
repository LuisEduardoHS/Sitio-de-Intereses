<?php
$paginaActual = basename($_SERVER["SCRIPT_NAME"]);
?>

<header class="site-header">
    <nav class="navbar" aria-label="Navegacion principal">
        <a href="/sitio_intereses/index.php" class="navbar-logo">
            <span>Sitio de Intereses</span>
        </a>

        <div class="navbar-links">
            <a href="/sitio_intereses/index.php" class="<?= $paginaActual === "index.php" ? "active" : "" ?>">
                Inicio
            </a>

            <a href="/sitio_intereses/galeria.php">
                Galeria
            </a>
        </div>
    </nav>
</header>