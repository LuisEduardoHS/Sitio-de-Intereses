<?php

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

function responderError(int $codigo, string $mensaje): void
{
    http_response_code($codigo);
    echo json_encode([
        "error" => $mensaje
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    responderError(405, "Método no permitido");
}

$orden = $_GET["orden"] ?? "-added";
$ordenesPermitidos = ["-added", "-rating", "-released", "released", "name", "-name"];

if (!in_array($orden, $ordenesPermitidos, true)) {
    responderError(400, "El parámetro 'orden' es inválido");
}

$filtroGenero = $_GET["genero"] ?? "";
$generosPermitidos = ["", "action", "adventure", "role-playing-games-rpg", "strategy"];

if (!in_array($filtroGenero, $generosPermitidos, true)) {
    responderError(400, "El parámetro 'genero' es inválido");
}

$filtroPlataforma = $_GET["plataforma"] ?? "";
// IDs de familias según /api/platforms/lists/parents de RAWG.
$plataformasPermitidas = [
    "" => null,
    "pc" => 1,
    "playstation" => 2,
    "xbox" => 3,
    "nintendo" => 7
];

if (!is_string($filtroPlataforma) || !array_key_exists($filtroPlataforma, $plataformasPermitidas)) {
    responderError(400, "El parámetro 'plataforma' es inválido");
}

$plataformaPadre = $plataformasPermitidas[$filtroPlataforma];

$busqueda = $_GET["buscar"] ?? "";

if (!is_string($busqueda) || strlen($busqueda) > 100) {
    responderError(400, "El parámetro 'buscar' es inválido o demasiado largo");
}

$busqueda = trim($busqueda);

require_once __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$apiKey = $_ENV['RAWG_API_KEY'] ?? "";

if (!is_string($apiKey) || $apiKey === "") {
    responderError(500, "La clave de API de RAWG no está configurada en el archivo .env");
}

$parametros = [
    "key" => $apiKey,
    "page_size" => 12,
    "page" => 1,
    "ordering" => $orden
];

if ($busqueda !== "") {
    $parametros["search"] = $busqueda;
}

if ($filtroGenero !== "") {
    $parametros["genres"] = $filtroGenero;
}

if ($plataformaPadre !== null) {
    $parametros["parent_platforms"] = $plataformaPadre;
}

$url = "https://api.rawg.io/api/games?" . http_build_query($parametros);

$curl = curl_init($url);

if ($curl === false) {
    responderError(500, "No fue posible preparar la solicitud.");
}

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_HTTPHEADER => [
        "Accept: application/json"
    ]
]);

$respuesta = curl_exec($curl);
$codigoHttp = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ($respuesta === false) {
    error_log("Error de conexión con RAWG (cURL " . curl_errno($curl) . ")");
    curl_close($curl);

    responderError(502, "No fue posible conectar con RAWG.");
}

curl_close($curl);

if ($codigoHttp !== 200) {
    error_log("RAWG respondió con HTTP " . $codigoHttp);

    responderError(502, "RAWG no pudo completar la solicitud.");
}

$datos = json_decode($respuesta, true);

if (
    !is_array($datos) ||
    !isset($datos["results"]) ||
    !is_array($datos["results"])
) {
    responderError(502, "RAWG devolvió una respuesta inesperada.");
}

$juegos = [];

foreach ($datos["results"] as $juego) {

    if (!is_array($juego) || !isset($juego["id"], $juego["name"])) {
        continue;
    }

    $generos = [];

    foreach (($juego["genres"] ?? []) as $genero) {
        if (isset($genero["name"])) {
            $generos[] = $genero["name"];
        }
    }

    $juegos[] = [
        "id" => $juego["id"],
        "nombre" => $juego["name"],
        "imagen" => $juego["background_image"] ?? null,
        "lanzamiento" => $juego["released"] ?? null,
        "generos" => $generos
    ];
}

echo json_encode([
    "total" => $datos["count"] ?? 0,
    "resultados" => $juegos
], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

?>
