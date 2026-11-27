
<?php
session_start();

// Crear un token CSRF si todavía no existe.
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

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

            <form
                class="auth-form"
                action="acciones/registrar_usuario.php"
                method="POST"
                autocomplete="on"
            >

                <!-- Protección CSRF -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION["csrf_token"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                >

                <div class="auth-field">
                    <label for="register-name">Nombre</label>

                    <input
                        id="register-name"
                        name="nombre"
                        type="text"
                        autocomplete="name"
                        placeholder="Tu nombre"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="auth-field">
                    <label for="register-email">
                        Correo electrónico
                    </label>

                    <input
                        id="register-email"
                        name="correo"
                        type="email"
                        autocomplete="email"
                        placeholder="nombre@correo.com"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="auth-field">
                    <label for="register-password">
                        Contraseña
                    </label>

                    <input
                        id="register-password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Contraseña"
                        minlength="8"
                        required
                    >
                </div>

                <div class="auth-field">
                    <label for="register-password-confirm">
                        Confirmar contraseña
                    </label>

                    <input
                        id="register-password-confirm"
                        name="password_confirm"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Repite la contraseña"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit">
                    Crear cuenta
                </button>

            </form>

            <p class="auth-switch">
                ¿Ya tienes cuenta?
                <a href="iniciar_sesion.php">
                    Iniciar sesión
                </a>
            </p>

        </section>
    </main>

</body>
</html>
