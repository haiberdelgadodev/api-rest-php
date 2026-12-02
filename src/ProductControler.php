<?php

require_once __DIR__ . "/../config/database.php";
require_once "Product.php";

class ProductControler{
    private $db;
    private $product;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->product = new Product($this->db);
    }

    public function create(){
        $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->nombre) && !empty($data->descripcion) && !empty($data->precio)) {
            $this->product->nombre = $data->nombre;
            $this->product->descripcion = $data->descripcion;
            $this->product->precio = $data->precio;

            if ($this->product->create()) {
                http_response_code(201);
                echo json_encode(["message" => "Producto creado exitosamente"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "producto no creado"]);
            }
            
        } else {
            http_response_code(403);
            echo json_encode(["message" => "Datos imcompletos para crear el producto"]);
        }
        
    }

    public function read(){
        $stmt = $this->product->read();
        $num = $stmt->rowCount();

        if($num > 0){
            $product_arr = [];
            $product_arr["registros"] = [];

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);

                $product_item =[
                    "id" => $id,
                    "nombre" => $nombre,
                    "descripcion" => $descripcion,
                    "precio" => $precio
                ];
                
                array_push($product_arr["registros"], $product_item);
            }

            http_response_code(200);
            echo json_encode($product_arr);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "No se encontraron productos"]);
        }
    }

    public function update(){
         $data = json_decode(file_get_contents("php://input"));

        if (!empty($data->nombre) && !empty($data->descripcion) && !empty($data->precio && !empty($data->id))) {
            $this->product->nombre = $data->nombre;
            $this->product->descripcion = $data->descripcion;
            $this->product->precio = $data->precio;
            $this->product->id = $data->id;

            if ($this->product->update()) {
                http_response_code(200);
                echo json_encode(["message" => "Producto actualizado exitosamente"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "producto no actualizado"]);
            }
            
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos imcompletos para actualizar el producto"]);
        }
    }

    public function delete(){
         $data = json_decode(file_get_contents("php://input"));

        if (!empty(!empty($data->id))) {
            $this->product->id = $data->id;

            if ($this->product->delete()) {
                http_response_code(200);
                echo json_encode(["message" => "Producto eliminado exitosamente"]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "producto no eliminado"]);
            }
            
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Datos imcompletos para eliminar el producto"]);
        }
    }
}