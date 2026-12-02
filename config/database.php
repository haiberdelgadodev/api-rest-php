
<?php

class Database
{
    private $host;
    private $db_name;
    private $username;
    private $password;

    public $conn;

    public function __construct()
    {
        $this->host     = $_ENV['DB_HOST'] ?? getenv('DB_HOST');
        $this->db_name  = $_ENV['DB_NAME'] ?? getenv('DB_NAME');
        $this->username = $_ENV['DB_USER'] ?? getenv('DB_USER');
        $this->password = $_ENV['DB_PASS'] ?? getenv('DB_PASS');
    }

    public function getConnection()
    {
        try {

            if (!$this->host || !$this->db_name || $this->username === false || $this->username === null) {
                throw new RuntimeException(
                    "Faltan variables de entorno para la conexión."
                );
            }

            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->conn->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            return $this->conn;

        } catch (PDOException $e) {

            throw new RuntimeException(
                "Error al conectar con MySQL: " . $e->getMessage(),
                0,
                $e
            );
        }
    }
}
