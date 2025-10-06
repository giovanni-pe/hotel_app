<?php

namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Client;

class ClientRepository extends BaseRepository {
    public function __construct() {
        parent::__construct('clients', Client::class);
    }

    public function findClientByDni(string $dni): ?Client {
        $sql = "SELECT * FROM {$this->tableName} WHERE dni = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $dni);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }  
}
