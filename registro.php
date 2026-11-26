<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta | Sitio de Intereses</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php require_once __DIR__ . "/includes/navbar.php"; ?>

    <main class="auth-main">
        <section class="auth-panel">
            <span class="section-eyebrow">CUENTA</span>
            <h1>Crear cuenta</h1>

            <form class="auth-form" method="post" autocomplete="off">
                <div class="auth-field">
                    <label for="register-name">Nombre</label>
                    <input id="register-name" type="text" autocomplete="name" placeholder="Tu nombre">
                </div>

                <div class="auth-field">
                    <label for="register-email">Correo electrónico</label>
                    <input id="register-email" type="email" autocomplete="email" placeholder="nombre@correo.com">
                </div>

                <div class="auth-field">
                    <label for="register-password">Contraseña</label>
                    <input id="register-password" type="password" autocomplete="new-password" placeholder="Contraseña">
                </div>

                <div class="auth-field">
                    <label for="register-password-confirm">Confirmar contraseña</label>
                    <input id="register-password-confirm" type="password" autocomplete="new-password" placeholder="Repite la contraseña">
                </div>

                <p class="form-note">Vista de muestra; no se guardan datos.</p>
                <button type="submit" disabled>Crear cuenta</button>
            </form>

            <details class="validation-preview">
                <summary>Ver ejemplo de validación</summary>
                <p class="validation-error">Revisa los campos marcados. Este estado es solo visual.</p>
            </details>

            <p class="auth-switch">
                ¿Ya tienes cuenta? <a href="iniciar_sesion.php">Iniciar sesión</a>
            </p>
        </section>
    </main>
</body>
</html>
