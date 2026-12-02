<?php

require_once __DIR__ . "/../config/database.php";
require_once "User.php";

class UserController
{
    private $db;
    private $user;
    private $password;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function register()
    {
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->name) && !empty($data->email) && !empty($data->password)) {
            
            $this->user->name = $data->name;
            $this->user->email = $data->email;
            $this->user->password = $data->password;

            if ($this->user->register()) {
                http_response_code(201);
                json_encode(["message" =>"Usuario Creado exitosamnete"]);
            } else {
                http_response_code(503);
                json_encode(["message" =>"Ha ocurrido un error en la creación del usuario"]);
            }            

        } else {
            http_response_code(400);
            json_encode(["message" =>"Datos incompletos"]);     
        
        }
    }
}

