<?php


namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Product;

class ProductRepository extends BaseRepository {
    public function __construct() {
        parent::__construct('products', Product::class);
    }
    public function findProductByName(string $name): ?Product {
        $sql = "SELECT * FROM {$this->tableName} WHERE name = ? ";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }  
}

?>