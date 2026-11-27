<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método no permitido");
}

$tokenRecibido = $_POST["csrf_token"] ?? "";
$tokenSesion = $_SESSION["csrf_token"] ?? "";

if (
    !is_string($tokenRecibido) ||
    !is_string($tokenSesion) ||
    $tokenSesion === "" ||
    !hash_equals($tokenSesion, $tokenRecibido)
) {
    http_response_code(403);
    exit("Token CSRF inválido");
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";
$passwordConfirm = $_POST["password_confirm"] ?? "";

$errores = [];

if (!is_string($nombre) ||
    $nombre === "" ||
    mb_strlen($nombre, "UTF-8") > 100
) {
    $errores[] = "El nombre es obligatorio y debe tener máximo 100 caracteres.";
}

if (!is_string($passwordConfirm) ||
    $password !== $passwordConfirm
) {
    $errores[] = "Las contraseñas no coinciden.";
}

if (!empty($errores)) {
    http_response_code(422);

    echo "<h2>Se encontraron errores:</h2>";

    foreach ($errores as $error) {
        echo "<p>" .
            htmlspecialchars($error, ENT_QUOTES, "UTF-8") .
            "</p>";
    }

    echo '<a href="../registro.php">Volver al registro</a>';
    exit;
}

require_once __DIR__ . "/../config/conexion.php";

if (strlen($password) > 72) {
    http_response_code(422);
    exit("La contraseña no puede tener más de 72 caracteres.");
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    $sql = "
        INSERT INTO usuarios (
            nombre,
            correo,
            password_hash
        )
        VALUES (
            :nombre,
            :correo,
            :password_hash
        )
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ":nombre" => $nombre,
        ":correo" => $correo,
        ":password_hash" => $passwordHash
    ]);

    echo "<h2>Cuenta creada correctamente</h2>";
    echo "<p>Tu usuario fue registrado en MySQL.</p>";
    echo '<a href="../iniciar_sesion.php">Ir a iniciar sesión</a>';

} catch (PDOException $error) {
    if (
        $error->getCode() === "23000" &&
        ($error->errorInfo[1] ?? null) == 1062
    ) {
        http_response_code(409);

        echo "<h2>El correo ya está registrado</h2>";
        echo '<a href="../registro.php">Volver al registro</a>';

    } else {
        error_log($error->getMessage());

        http_response_code(500);

        echo "<h2>No fue posible crear la cuenta</h2>";
        echo "<p>Intenta nuevamente más tarde.</p>";
    }
}

?>