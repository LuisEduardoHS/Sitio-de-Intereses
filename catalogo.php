<?php

$busqueda = trim($_GET["buscar"] ?? "");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo de VideoJuegos</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>

<body>

    <?php require_once __DIR__ . "/includes/navbar.php"; ?>

    <main class="catalog-main">

        <section class="catalog-toolbar">

            <h1>Catálogo de videojuegos</h1>
            <p class="catalog-demo-note">Selección de muestra</p>

            <form
                action="catalogo.php"
                method="GET"
                class="catalog-search"
                role="search"
            >
                <label for="buscar-catalogo" class="sr-only">
                    Buscar videojuegos
                </label>

                <input
                    type="search"
                    id="buscar-catalogo"
                    name="buscar"
                    placeholder="Buscar videojuegos..."
                    value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>"
                >

                <button type="submit">Buscar</button>
            </form>

            <div class="catalog-filters">

                <select id="filtro-genero" aria-label="Filtrar por género">
                    <option value="">Todos los géneros</option>
                    <option value="action">Acción</option>
                    <option value="adventure">Aventura</option>
                    <option value="role-playing-games-rpg">RPG</option>
                    <option value="strategy">Estrategia</option>
                </select>

                <select id="filtro-plataforma" aria-label="Filtrar por plataforma">
                    <option value="">Todas las plataformas</option>
                    <option value="pc">PC</option>
                    <option value="playstation">PlayStation</option>
                    <option value="xbox">Xbox</option>
                    <option value="nintendo">Nintendo</option>
                </select>

                <select id="orden-catalogo" aria-label="Ordenar videojuegos">
                    <option value="popularidad">Más populares</option>
                    <option value="recientes">Más recientes</option>
                    <option value="nombre">Nombre A-Z</option>
                </select>

            </div>

        </section>

        <section class="catalog-results">

            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">EXPLORAR</span>
                    <h2>Videojuegos</h2>
                </div>
            </div>

            <div class="catalog-grid">

                <article class="catalog-card">
                    <div class="catalog-cover game-cover-purple">
                        <span>HK</span>
                    </div>

                    <div class="catalog-card-info">
                        <h3><a href="juego.php">Hollow Knight</a></h3>
                        <p>Acción · Aventura</p>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-cover game-cover-gold">
                        <span>ER</span>
                    </div>

                    <div class="catalog-card-info">
                        <h3>Elden Ring</h3>
                        <p>RPG · Acción</p>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-cover game-cover-green">
                        <span>SV</span>
                    </div>

                    <div class="catalog-card-info">
                        <h3>Stardew Valley</h3>
                        <p>Simulación · RPG</p>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-cover game-cover-purple">
                        <span>CP</span>
                    </div>

                    <div class="catalog-card-info">
                        <h3>Cyberpunk 2077</h3>
                        <p>RPG · Acción</p>
                    </div>
                </article>

            </div>

            <nav class="catalog-pagination" aria-label="Paginación de muestra">
                <span class="sr-only">Páginas de muestra</span>
                <button type="button" disabled>Anterior</button>
                <span class="pagination-current" aria-current="page">1</span>
                <span>2</span>
                <span>3</span>
                <button type="button" disabled>Siguiente</button>
            </nav>

        </section>

        <details class="catalog-state-preview">
            <summary>Estados de interfaz (muestra)</summary>
            <div class="catalog-state-grid">
                <div class="catalog-state">
                    <span class="state-indicator state-loading"></span>
                    <strong>Cargando catálogo</strong>
                    <p>Indicador visual de carga.</p>
                </div>
                <div class="catalog-state">
                    <span class="state-indicator state-empty"></span>
                    <strong>Sin resultados</strong>
                    <p>Estado vacío de ejemplo.</p>
                </div>
                <div class="catalog-state">
                    <span class="state-indicator state-error"></span>
                    <strong>No se pudo cargar</strong>
                    <p>Estado de error de ejemplo.</p>
                </div>
            </div>
        </details>

    </main>

</body>
</html>