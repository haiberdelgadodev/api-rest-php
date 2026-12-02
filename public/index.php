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

require_once __DIR__ . "/../src/ProductControler.php";
require_once __DIR__ . "/../src/AuthControler.php";
require_once __DIR__ . "/../src/UserController.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$method = $_SERVER["REQUEST_METHOD"];
$headers = getallheaders();
$authHeader = isset($headers["Authorization"]) ? $headers["Authorization"] : "";
$publicRoutes = ["register"];

$page = isset($_GET["user"]) ? $_GET["user"] : "/";

if(!in_array($page, $publicRoutes)){
    if (preg_match("/Bearer\s(\S+)/", $authHeader, $matches)) {
        $token = $matches[1];

        try {
            AuthControler::validateToken($token);
        } catch (\Throwable $th) {
            http_response_code(401);
            echo json_encode(["message" => "Acceso no autorizado.", "error" => $th->getMessage()]);
            exit();
        }
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Token no autorizado."]);
        exit();
    }
}

$productController = new ProductControler();
$userControler = new UserController();

switch ($method) {
    case 'POST':
        if($page == "register"){
            $userControler->register();
        } else if($page == "create-product"){
            $productController->create();
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Ruta no encontrada"]);
        }        
        break;        
    case 'GET': 
        if ($page == "/") {
            $productController->read();
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Ruta no encontrada"]);
        }
        break;    
    case 'PUT':
        if ($page == "/") {
            $productController->update();
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Ruta no encontrada"]);
        }
        break;        
    case 'DELETE': 
        if ($page == "/") {
            $productController->delete();
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Ruta no encontrada"]);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido"]);
        break;
}