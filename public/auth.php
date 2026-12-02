<?php

$env = parse_ini_file(__DIR__ . "/../.env");

if ($env === false) {
    http_response_code(500);
    echo json_encode(["message" => "No se pudo leer el archivo .env"]);
    exit;
}

foreach ($env as $clave => $valor) {
    $_ENV[$clave] = $valor;
}

require_once __DIR__ . "/../src/AuthControler.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$method = $_SERVER["REQUEST_METHOD"];
$AuthControler = new AuthControler();

switch ($method) {
    case 'POST':
        $AuthControler->login();
        break; 
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido"]);
        break;
}