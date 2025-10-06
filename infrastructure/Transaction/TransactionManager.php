<?php
namespace Infrastructure\Transaction;

use Exception;
use Infrastructure\DataProvider\DataProvider;
use mysqli;

class TransactionManager {
    private $connection;

    public function __construct(DataProvider $dataProvider) {
        $this->connection = $dataProvider->getConnection();
    }

    /**
     * Ejecuta una función de forma transaccional.
     * Si ocurre una excepción, hace rollback; de lo contrario, commit.
     *
     * @param callable $callback Función que recibe la conexión y realiza las operaciones.
     * @return mixed Resultado del callback.
     * @throws Exception
     */
    public function transactional(callable $callback) {
        try {
            $this->connection->begin_transaction();
            $result = $callback($this->connection);
            $this->connection->commit();
            
            return $result;
        } catch (Exception $e) {
            $this->connection->rollback();
            throw $e;
        }
    }
}
?>
