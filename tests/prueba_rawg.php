<?php

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Acceso no permitido");
}

require_once __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$apiKey = $_ENV['RAWG_API_KEY'] ?? "";

if ($apiKey === "") {
    exit("La clave de API de RAWG no está configurada en el archivo .env");
}

$parametros = http_build_query([
    'key' => $apiKey,
    "search" => 'Hollow Knight',
    'page_size' => 5
]);

$url = "https://api.rawg.io/api/games?" . $parametros;

$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => false
]);

$respuesta = curl_exec($curl);
$codigoHttp = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ($respuesta === false) {
    curl_close($curl);
    exit("ERROR: No fue posible conectar con RAWG.\n");
}

curl_close($curl);

echo "Código HTTP: $codigoHttp\n";

if ($codigoHttp !== 200) {
    exit("ERROR: RAWG no aceptó la solicitud.\n");
}

$datos = json_decode($respuesta, true);

if (!is_array($datos) || !isset($datos["results"])) {
    exit("ERROR: Respuesta JSON inesperada.\n");
}

echo "\nVideojuegos encontrados:\n\n";

foreach ($datos["results"] as $juego) {
    echo "ID RAWG: " . ($juego["id"] ?? "N/D") . "\n";
    echo "Nombre: " . ($juego["name"] ?? "N/D") . "\n";
    echo "Lanzamiento: " . ($juego["released"] ?? "N/D") . "\n";
    echo "-----------------------------\n";
}

?>