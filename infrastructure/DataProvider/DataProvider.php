<?php


namespace Infrastructure\DataProvider;

use Exception;
use mysqli;
use Dotenv\Dotenv;
class DataProvider {
    private $connection;

    public function __construct() {

        $dotenv = Dotenv::createImmutable(__DIR__ . "/../../");
        $dotenv->load();

  
        $this->connection = new mysqli(
            $_ENV['DB_HOST'],
            $_ENV['DB_USER'],
            $_ENV['DB_PASSWORD'],
            $_ENV['DB_NAME']
        );

 
        if ($this->connection->connect_error) {
            throw new Exception("Error en la conexión: " . $this->connection->connect_error);
        }

        $this->connection->set_charset("utf8");
    }

    /**
     * Devuelve la instancia de conexión.
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Cierra la conexión a la base de datos.
     */
    public function closeConnection() {
        if ($this->connection) {
            $this->connection->close();
        }
    }
    
}
?>
