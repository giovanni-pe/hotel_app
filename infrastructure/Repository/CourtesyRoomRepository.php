<?php

namespace Infrastructure\Repository;

use Exception;
use Domain\Entity\ApiResponse;
use Domain\Entity\CourtesyRoom;
use Infrastructure\Repository\Base\BaseRepository;

class CourtesyRoomRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('courtesy_rooms', CourtesyRoom::class);
    }
    public function saveCourtes(CourtesyRoom $courtesyRoom): array
    {
        return (empty($courtesyRoom->getId())) ?
            $this->insert($courtesyRoom) :
            $this->update($courtesyRoom);
    }

    

    public function insert(CourtesyRoom $courtesyRoom): array
    {
        $columns = $this->getFilteredColumns();
        $query = $this->buildInsertQuery($columns);
        $params = $this->getParamsFromData($courtesyRoom->toArray(), $columns);

        try {
            $stmt = $this->executeQuery($query, $params);
            return ApiResponse::successResult($stmt->affected_rows, [], $stmt->insert_id);
        } catch (Exception $e) {
            throw new Exception("Error saving courtesy room record: " . $e->getMessage());
        }
    }
    public function update(CourtesyRoom $courtesyRoom): array
    {
        if (empty($courtesyRoom->id))   throw new Exception("ID is required for update.");
        $columns = $this->getFilteredColumns();
        $query = $this->buildUpdateQuery($columns);
        $params = array_merge($this->getParamsFromData($courtesyRoom->toArray(), $columns), [$courtesyRoom->id]);
        try {
            $stmt = $this->executeQuery($query, $params);
            return ApiResponse::successResult($stmt->affected_rows, [], $courtesyRoom->id);
        } catch (Exception $e) {
            throw new Exception("Error updating courtesy room record: " . $e->getMessage());
        }
    }

    public function listProductsWithCourtesy(int $clientId, int $roomId): array
    {
        $query = "SELECT  p.id, p.name,cr.id as courtesy_id,
            CASE 
                WHEN cr.id IS NOT NULL THEN 1
                ELSE 0
            END AS status
        FROM products p 
        LEFT JOIN courtesy_rooms cr  ON p.id = cr.product_id 
          AND cr.client_id = ?  AND cr.room_id = ? where p.product_type_id =12  ORDER BY p.name ";
        try {
            $stmt = $this->executeQuery($query, [$clientId, $roomId]);
            $result = $stmt->get_result();
            $products = [];
            while ($row = $result->fetch_assoc()) {
                //$row['status'] = (int)$row['status'];
                $products[] = $row;
            }
            return ApiResponse::successResult($stmt->affected_rows, $products);
        } catch (Exception $e) {
            throw new Exception("Error updating courtesy room record: " . $e->getMessage());
        }
    }
    public function getProductsByCategory(int $categoryId): array {
    $query = " SELECT p.id, p.name, pc.quantity_default, 1 AS status
        FROM product_category pc
        JOIN products p ON pc.product_id = p.id
WHERE pc.product_id = ?
    ";

    try {
        $stmt = $this->executeQuery($query, [$categoryId]);
        $result = $stmt->get_result();
        $products = [];

        while ($row = $result->fetch_assoc()) {
            // status ya viene con valor 1 desde la consulta SQL
            $products[] = $row;
        }

        return ApiResponse::successResult($stmt->affected_rows, $products);

    } catch (Exception $e) {
        throw new Exception("Error fetching products by category: " . $e->getMessage());
    }
}

public function delete_(int $courtesyId): bool
{
    $query = "DELETE FROM courtesy_rooms WHERE id = ?";
    try {
        $stmt = $this->executeQuery($query, [$courtesyId]);
        return $stmt->affected_rows > 0;
    } catch (Exception $e) {
        throw new Exception("Error deleting courtesy room record: " . $e->getMessage());
    }
}

public function getProductsStatusByCategoryAndClientRoom(int $clientId, int $roomId, int $categoryId,int $receptionId): array
{
   
   $query = " SELECT 
    p.id , 
    p.name, 
    cr.id as courtesy_id,
    cr.quantity,
    pc.quantity_default,
    CASE 
        WHEN cr.id IS NOT NULL THEN 1  
        ELSE 0                      
    END AS status
FROM product_category_room pc
JOIN products p ON pc.product_id = p.id
LEFT JOIN courtesy_rooms cr ON cr.product_id = p.id 
    AND cr.client_id = ? 
    AND cr.room_id = ?
    AND cr.reception_id = ?
WHERE pc.category_id = ?
";
    try {
        $stmt = $this->executeQuery($query, [$clientId, $roomId,$receptionId, $categoryId]);
        $result = $stmt->get_result();
        $products = [];

        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        return ApiResponse::successResult($stmt->affected_rows, $products);

    } catch (Exception $e) {
        throw new Exception("Error fetching products status: " . $e->getMessage());
    }
}

public function getCourtesyRoomById(int $courtesyId): ?array
{
    $query = "SELECT * FROM courtesy_rooms WHERE id = ?";
    $stmt = $this->executeQuery($query, [$courtesyId]);
    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}
    public function decreaseProductStock(int $productId, int $quantity): bool
    {
        $query = "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?";
        $stmt = $this->executeQuery($query, [$quantity, $productId, $quantity]);
        return $stmt->affected_rows > 0;
    }
    public function increaseProductStock(int $productId, int $quantity): bool
    {
        $query = "UPDATE products SET stock = stock + ? WHERE id = ?";
        $stmt = $this->executeQuery($query, [$quantity, $productId]);
        return $stmt->affected_rows > 0;
    }
    public function deleteCourtesyByProductClientRoom(int $productId, int $clientId, int $roomId): bool {
    $query = "DELETE FROM courtesy_rooms WHERE product_id = ? AND client_id = ? AND room_id = ?";
    $stmt = $this->executeQuery($query, [$productId, $clientId, $roomId]);
    return $stmt->affected_rows > 0;
}

}
