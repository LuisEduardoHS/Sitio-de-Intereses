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
    <title>Sitio de Intereses</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    
    <?php include __DIR__ . "/includes/navbar.php"; ?>
    
    <main class="home-main">
        <section class="hero">
            <div class="hero-content">
                <span class="hero-eyebrow">
                    Juegos:
                </span>

                <form class="hero-search" action="catalogo.php" method="GET">
                    <label for="buscar-juego" class="sr-only">
                        Buscar un juego
                    </label>

                    <input type="text" id="buscar-juego" name="buscar" placeholder="Buscar un juego...">

                    <button type="submit">
                        Buscar
                    </button>
                </form>
            </div>
        </section> 

        <section class="featured-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">Explora</span>
                    <h2>Juegos destacados</h2>
                </div>

                <a href="catalogo.php" class="section-link">
                    Ver catalogo completo
                </a>
            </div>

            <div class="games-grid">
                <article class="game-card">
                    <div class="game-cover game-cover-purple">
                        <span>HK</span>
                    </div>

                    <h3>Hollow Knight</h3>
                    <p>Acción · Aventura</p>
                </article>

                <article class="game-card">
                    <div class="game-cover game-cover-gold">
                        <span>ER</span>
                    </div>

                    <h3>Elden Ring</h3>
                    <p>RPG · Acción</p>
                </article>

                <article class="game-card">
                    <div class="game-cover game-cover-green">
                        <span>SV</span>
                    </div>

                    <h3>Stardew Valley</h3>
                    <p>Simulación · RPG</p>
                </article>
            </div>
        </section>

    </main>

</body>
</html>