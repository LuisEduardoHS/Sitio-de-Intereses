<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hollow Knight | Sitio de Intereses</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php require_once __DIR__ . "/includes/navbar.php"; ?>

    <?php
    $opiniones = [
        [
            "usuario" => "Jugador 01",
            "fecha" => "2025-02-14",
            "fecha_texto" => "14 feb. 2025",
            "texto" => "Un mundo muy cuidado y una exploración que recompensa la curiosidad.",
            "imagen" => true,
        ],
        [
            "usuario" => "Jugador 02",
            "fecha" => "2025-01-28",
            "fecha_texto" => "28 ene. 2025",
            "texto" => "El combate es preciso y la música acompaña muy bien cada zona.",
            "imagen" => false,
        ],
    ];
    ?>

    <main class="game-detail-main">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="catalogo.php">Catálogo</a>
            <span aria-hidden="true">/</span>
            <span>Hollow Knight</span>
        </nav>

        <section class="game-detail-layout">
            <div class="detail-cover game-cover-purple" role="img" aria-label="Portada de muestra de Hollow Knight">
                <span>HK</span>
            </div>

            <div class="game-detail-info">
                <span class="section-eyebrow">FICHA DE MUESTRA</span>
                <h1>Hollow Knight</h1>
                <p class="game-detail-description">
                    Explora un reino subterráneo conectado por cavernas, criaturas y secretos.
                </p>

                <dl class="game-metadata">
                    <div>
                        <dt>Lanzamiento</dt>
                        <dd>24 de febrero de 2017</dd>
                    </div>
                    <div>
                        <dt>Géneros</dt>
                        <dd>Acción · Aventura · Metroidvania</dd>
                    </div>
                    <div>
                        <dt>Plataformas</dt>
                        <dd>PC · Nintendo Switch · PlayStation · Xbox</dd>
                    </div>
                    <div>
                        <dt>Desarrollador</dt>
                        <dd>Team Cherry</dd>
                    </div>
                    <div>
                        <dt>Distribuidor</dt>
                        <dd>Team Cherry</dd>
                    </div>
                </dl>
            </div>
        </section>

        <section class="detail-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">IMÁGENES</span>
                    <h2>Capturas</h2>
                </div>
            </div>

            <div class="screenshot-grid" aria-label="Capturas de muestra">
                <div class="screenshot-placeholder screenshot-purple" role="img" aria-label="Captura de muestra 1">
                    <span>Captura 01</span>
                </div>
                <div class="screenshot-placeholder screenshot-green" role="img" aria-label="Captura de muestra 2">
                    <span>Captura 02</span>
                </div>
                <div class="screenshot-placeholder screenshot-neutral" role="img" aria-label="Captura de muestra 3">
                    <span>Captura 03</span>
                </div>
            </div>
        </section>

        <section class="detail-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">COMUNIDAD</span>
                    <h2>Opiniones</h2>
                </div>
            </div>

            <div class="review-list">
                <?php foreach ($opiniones as $opinion): ?>
                    <?php require __DIR__ . "/includes/opinion-card.php"; ?>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="detail-section review-compose-section">
            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">TU OPINIÓN</span>
                    <h2>Escribe una opinión</h2>
                </div>
            </div>

            <form class="review-form" method="post" enctype="multipart/form-data">
                <label for="opinion-text">Comentario</label>
                <textarea id="opinion-text" placeholder="Comparte una opinión breve..."></textarea>

                <label for="opinion-image">Imagen opcional</label>
                <input id="opinion-image" type="file" accept="image/*">

                <p class="form-note">Vista de muestra. El envío aún no está disponible.</p>
                <button type="submit" disabled>Enviar opinión</button>
            </form>
        </section>
    </main>
</body>
</html>
