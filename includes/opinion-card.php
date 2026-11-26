<article class="review-card">
    <div class="review-card-heading">
        <div class="review-avatar" aria-hidden="true">
            <?= htmlspecialchars(substr($opinion["usuario"], 0, 1), ENT_QUOTES, "UTF-8") ?>
        </div>
        <div class="review-author">
            <h3><?= htmlspecialchars($opinion["usuario"], ENT_QUOTES, "UTF-8") ?></h3>
            <time datetime="<?= htmlspecialchars($opinion["fecha"], ENT_QUOTES, "UTF-8") ?>">
                <?= htmlspecialchars($opinion["fecha_texto"], ENT_QUOTES, "UTF-8") ?>
            </time>
        </div>
        <span class="review-demo-label">Muestra</span>
    </div>

    <p class="review-text"><?= htmlspecialchars($opinion["texto"], ENT_QUOTES, "UTF-8") ?></p>

    <?php if (!empty($opinion["imagen"])): ?>
        <div class="review-image-placeholder" role="img" aria-label="Imagen adjunta de muestra">
            <span>Imagen adjunta</span>
        </div>
    <?php endif; ?>

    <div class="review-actions" aria-label="Acciones no disponibles en esta vista">
        <button type="button" disabled>Editar</button>
        <button type="button" disabled>Eliminar</button>
    </div>
</article>
