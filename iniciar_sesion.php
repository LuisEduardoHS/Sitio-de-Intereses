<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Sitio de Intereses</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <?php require_once __DIR__ . "/includes/navbar.php"; ?>

    <main class="auth-main">
        <section class="auth-panel">
            <span class="section-eyebrow">CUENTA</span>
            <h1>Iniciar sesión</h1>

            <form class="auth-form" method="post" autocomplete="off">
                <div class="auth-field">
                    <label for="login-email">Correo electrónico</label>
                    <input id="login-email" type="email" autocomplete="email" placeholder="nombre@correo.com">
                </div>

                <div class="auth-field">
                    <label for="login-password">Contraseña</label>
                    <input id="login-password" type="password" autocomplete="current-password" placeholder="Contraseña">
                </div>

                <p class="form-note">Vista de muestra; el acceso no está conectado.</p>
                <button type="submit" disabled>Iniciar sesión</button>
            </form>

            <details class="validation-preview">
                <summary>Ver ejemplo de error</summary>
                <p class="validation-error">No se pudo validar la cuenta. Este estado es solo visual.</p>
            </details>

            <p class="auth-switch">
                ¿No tienes cuenta? <a href="registro.php">Crear cuenta</a>
            </p>
        </section>
    </main>
</body>
</html>
