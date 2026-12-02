<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/jwt_config.php";
require_once __DIR__ . "/../vendor/autoload.php";
require_once "User.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthControler {

    private $db;
    private $user;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function login(){
        $data = json_decode(file_get_contents("php://input"));

        if(!empty($data->email) && !empty($data->password))
        {
            $this->user->email = $data->email;
            $user = $this->user->findByEmail();

            if ($user && password_verify($data->password, $user["password"])) {
                $token = [
                    "iss" => JwtConfig::getIssuer(),
                    "aud" => JwtConfig::getAudience(),
                    "iat" => JwtConfig::getIssueAt(),
                    "exp" => JwtConfig::getExpirationTime(),
                    "data" => [
                        "id" => $user["id"],
                        "email" => $user["email"]
                    ]
                ];

                $jwt = JWT::encode($token, JwtConfig::getKey(), 'HS256');
                http_response_code(200);
                echo json_encode(["message" => "Inicio de sesión exitoso.", "token" => $jwt]);

            } else {
                http_response_code(401);
                echo json_encode(["message" => "Credenciales Invalidas."]);
            }            

        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos Incompletos."]);
        }
    }

    public static function validateToken($token)
    {
        try {
            $decode = JWT::decode($token, new Key(JwtConfig::getKey(), 'HS256'));
            return $decode;
        } catch (\Throwable $th) {
            http_response_code(401);
            echo json_encode(["message" => "Acceso no autorizado.", "error" => $th->getMessage()]);
            exit();
        }
    }

}